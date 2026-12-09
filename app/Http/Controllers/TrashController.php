<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\BerkasDigital;
use App\Models\Book;
use App\Models\ExemplarBook;
use App\Models\RakBook;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class TrashController extends Controller
{
    /**
     * Daftar modul yang mendukung Soft Delete.
     * Tambahkan model lain (misal Category, Publisher, Peminjaman) jika ada.
     */
    private function getModules(): array
    {
        $candidates = [
            'books' => [
                'label' => 'Buku',
                'model' => Book::class,
                'field' => 'title',
            ],
            'exemplars' => [
                'label' => 'Eksemplar Buku',
                'model' => ExemplarBook::class,
                'field' => null, // Dideteksi otomatis
            ],
            'raks' => [
                'label' => 'Rak Buku',
                'model' => RakBook::class,
                'field' => 'nama_rak',
            ],
            'berkas' => [
                'label' => 'Berkas Digital',
                'model' => BerkasDigital::class,
                'field' => 'lokasi_berkas',
            ],
            'authors' => [
                'label' => 'Penulis / Author',
                'model' => Author::class,
                'field' => 'name',
            ],
            'users' => [
                'label' => 'Pengguna / Anggota',
                'model' => User::class,
                'field' => 'nama_lengkap',
            ],
            'roles' => [
                'label' => 'Role / Hak Akses',
                'model' => Role::class,
                'field' => 'name',
            ],
        ];

        $activeModules = [];
        foreach ($candidates as $key => $config) {
            if (!class_exists($config['model'])) {
                continue;
            }

            $instance = new $config['model']();
            $table    = $instance->getTable();

            // Hanya tampilkan modul yang tabelnya benar-benar memiliki kolom deleted_at
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'deleted_at')) {
                $activeModules[$key] = $config;
            }
        }

        return $activeModules;
    }

    /**
     * Ambil teks identitas utama dari setiap baris data yang terhapus
     */
    private function resolveDisplayName($item, ?string $preferredField): string
    {
        if ($preferredField && !empty($item->{$preferredField})) {
            return (string) $item->{$preferredField};
        }

        foreach (['title', 'nama_lengkap', 'name', 'nama_rak', 'kode_exemplar', 'kode_eksemplar', 'email', 'lokasi_berkas'] as $col) {
            if (!empty($item->{$col})) {
                return (string) $item->{$col};
            }
        }

        return 'Data #' . $item->id;
    }

    public function index(Request $request)
    {
        $modules   = $this->getModules();
        $activeTab = $request->input('module', array_key_first($modules));

        if (!isset($modules[$activeTab])) {
            $activeTab = array_key_first($modules);
        }

        // Hitung jumlah data di tempat sampah untuk tiap modul
        $counts = [];
        foreach ($modules as $key => $config) {
            $counts[$key] = $config['model']::onlyTrashed()->count();
        }

        $currentConfig = $modules[$activeTab];
        $trashedItems  = $currentConfig['model']::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate(15)
            ->withQueryString();

        $trashedItems->getCollection()->transform(function ($item) use ($currentConfig) {
            $item->display_name = $this->resolveDisplayName($item, $currentConfig['field']);
            return $item;
        });

        return view('trash.index', compact('modules', 'activeTab', 'counts', 'trashedItems', 'currentConfig'));
    }

    public function restore(string $module, int $id)
    {
        $modules = $this->getModules();
        abort_unless(isset($modules[$module]), 404);

        $item = $modules[$module]['model']::onlyTrashed()->findOrFail($id);
        $item->restore();

        return redirect()
            ->route('trash.index', ['module' => $module])
            ->with('success', 'Data berhasil dipulihkan dari sampah.');
    }

    public function restoreAll(string $module)
    {
        $modules = $this->getModules();
        abort_unless(isset($modules[$module]), 404);

        $count = $modules[$module]['model']::onlyTrashed()->count();
        $modules[$module]['model']::onlyTrashed()->restore();

        return redirect()
            ->route('trash.index', ['module' => $module])
            ->with('success', "Berhasil memulihkan {$count} data {$modules[$module]['label']}.");
    }

    public function forceDelete(string $module, int $id)
    {
        $modules = $this->getModules();
        abort_unless(isset($modules[$module]), 404);

        $item = $modules[$module]['model']::onlyTrashed()->findOrFail($id);

        // Jika Berkas Digital dihapus permanen, hapus juga file fisiknya di storage
        if ($module === 'berkas' && !empty($item->lokasi_berkas) && Storage::disk('public')->exists($item->lokasi_berkas)) {
            Storage::disk('public')->delete($item->lokasi_berkas);
        }

        $item->forceDelete();

        return redirect()
            ->route('trash.index', ['module' => $module])
            ->with('success', 'Data telah dihapus secara permanen.');
    }
}