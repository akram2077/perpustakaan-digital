<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ExemplarBook;
use App\Models\RakBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExemplarBookController extends Controller
{
    /**
     * Membaca struktur kolom & tipe ENUM langsung dari tabel exemplar_book
     */
    private function inspectTableSchema(): array
    {
        $tableName = (new ExemplarBook())->getTable();
        $rawColumns = DB::select("DESCRIBE `{$tableName}`");

        $columns = [];
        foreach ($rawColumns as $col) {
            $columns[$col->Field] = [
                'type'    => strtolower($col->Type),
                'null'    => $col->Null === 'YES',
                'key'     => $col->Key,
                'default' => $col->Default,
                'extra'   => strtolower($col->Extra),
            ];
        }

        $fieldNames = array_keys($columns);

        // 1. Deteksi otomatis kolom kode eksemplar
        $kodeCandidates = [
            'kode_exemplar',
            'kode_eksemplar',
            'no_eksemplar',
            'nomor_eksemplar',
            'kode_item',
            'kode_buku',
            'no_inventaris',
            'nomor_inventaris',
            'kode_barcode',
            'barcode',
            'kode',
            'code',
        ];

        $kodeColumn = null;
        foreach ($kodeCandidates as $candidate) {
            if (isset($columns[$candidate])) {
                $kodeColumn = $candidate;
                break;
            }
        }

        // Fallback: ambil kolom varchar pertama yang bukan status/kondisi/catatan
        if (!$kodeColumn) {
            foreach ($columns as $field => $meta) {
                if (
                    str_starts_with($meta['type'], 'varchar') &&
                    !in_array($field, ['status', 'kondisi', 'keterangan', 'catatan'], true)
                ) {
                    $kodeColumn = $field;
                    break;
                }
            }
        }

        // 2. Deteksi otomatis kolom foreign key rak
        $rakColumn = null;
        foreach (['rak_book_id', 'rak_id', 'id_rak'] as $rakCandidate) {
            if (isset($columns[$rakCandidate])) {
                $rakColumn = $rakCandidate;
                break;
            }
        }

        return [
            'table'       => $tableName,
            'columns'     => $columns,
            'field_names' => $fieldNames,
            'kode_column' => $kodeColumn ?? 'kode_exemplar',
            'rak_column'  => $rakColumn,
            'has_kondisi' => isset($columns['kondisi']),
        ];
    }

    /**
     * Menyesuaikan nilai status form dengan nilai ENUM di database (Indonesia / Inggris)
     */
    private function resolveStatusValue(string $inputStatus, array $columns): string
    {
        if (!isset($columns['status'])) {
            return $inputStatus;
        }

        $type = $columns['status']['type'];
        if (!str_starts_with($type, 'enum(')) {
            return $inputStatus;
        }

        // Ambil daftar nilai enum dari definisi kolom
        preg_match_all("/'([^']+)'/", $type, $matches);
        $allowedEnums = $matches[1] ?? [];

        if (in_array($inputStatus, $allowedEnums, true)) {
            return $inputStatus;
        }

        // Pemetaan otomatis jika database menggunakan istilah Bahasa Indonesia
        $map = [
            'available'   => ['tersedia', 'ada', 'baik', 'aktif'],
            'maintenance' => ['perawatan', 'rusak', 'perbaikan', 'maintenance'],
            'borrowed'    => ['dipinjam', 'pinjam'],
            'lost'        => ['hilang'],
        ];

        foreach ($map[$inputStatus] ?? [] as $alias) {
            if (in_array($alias, $allowedEnums, true)) {
                return $alias;
            }
        }

        return $allowedEnums[0] ?? $inputStatus;
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $bookId = $request->input('book_id');
        $status = $request->input('status');
        $schema = $this->inspectTableSchema();

        $exemplars = ExemplarBook::with(['book', 'rak'])
            ->when($search, function ($query, $search) use ($schema) {
                $query->where($schema['kode_column'], 'like', "%{$search}%")
                      ->orWhereHas('book', function ($q) use ($search) {
                          $q->where('title', 'like', "%{$search}%");
                      });
            })
            ->when($bookId, function ($query, $bookId) {
                $query->where('book_id', $bookId);
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $books = Book::orderBy('title')->get();

        return view('exemplars.index', compact('exemplars', 'books', 'search', 'bookId', 'status'));
    }

    public function create(Request $request)
    {
        $books = Book::orderBy('title')->get();
        $raks  = RakBook::orderBy('nama_rak')->get();
        $selectedBookId = $request->input('book_id');

        $lastId = ExemplarBook::max('id') ?? 0;
        $defaultStartNumber = $lastId + 1;

        return view('exemplars.create', compact('books', 'raks', 'selectedBookId', 'defaultStartNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id'      => ['required', 'integer', 'exists:' . Book::class . ',id'],
            'rak_id'       => ['nullable', 'integer', 'exists:' . RakBook::class . ',id'],
            'jumlah'       => ['required', 'integer', 'min:1', 'max:500'],
            'prefix_kode'  => ['required', 'string', 'max:30'],
            'nomor_mulai'  => ['required', 'integer', 'min:1'],
            'digit_angka'  => ['required', 'integer', 'min:2', 'max:6'],
            'status'       => ['required', 'string', 'max:30'],
            'kondisi'      => ['nullable', 'string', 'max:50'],
        ], [
            'book_id.required'     => 'Judul buku wajib dipilih.',
            'jumlah.required'      => 'Jumlah eksemplar wajib diisi.',
            'jumlah.min'           => 'Jumlah minimal 1 eksemplar.',
            'jumlah.max'           => 'Maksimal 500 eksemplar dalam satu kali proses.',
            'prefix_kode.required' => 'Awalan kode eksemplar wajib diisi.',
            'nomor_mulai.required' => 'Nomor urut awal wajib diisi.',
        ]);

        $schema     = $this->inspectTableSchema();
        $columns    = $schema['columns'];
        $kodeColumn = $schema['kode_column'];
        $rakColumn  = $schema['rak_column'];
        $dbStatus   = $this->resolveStatusValue($validated['status'], $columns);

        $jumlah     = (int) $validated['jumlah'];
        $nomorMulai = (int) $validated['nomor_mulai'];
        $digit      = (int) $validated['digit_angka'];
        $prefix     = trim($validated['prefix_kode']);

        $kodeList = [];
        for ($i = 0; $i < $jumlah; $i++) {
            $urut = str_pad((string) ($nomorMulai + $i), $digit, '0', STR_PAD_LEFT);
            $kodeList[] = "{$prefix}-{$urut}";
        }

        // Cek duplikat kode (termasuk yang soft-deleted agar tidak kena constraint UNIQUE MySQL)
        $existingKode = DB::table($schema['table'])
            ->whereIn($kodeColumn, $kodeList)
            ->pluck($kodeColumn)
            ->toArray();

        if (!empty($existingKode)) {
            $contohBentrok = implode(', ', array_slice($existingKode, 0, 5));
            return back()
                ->withInput()
                ->with('error', "Kode eksemplar berikut sudah terdaftar di database: {$contohBentrok}. Silakan ubah nomor urut awal.");
        }

        $now        = now();
        $dataInsert = [];

        foreach ($kodeList as $kode) {
            $row = [
                'book_id'   => $validated['book_id'],
                $kodeColumn => $kode,
            ];

            if ($rakColumn) {
                $row[$rakColumn] = $validated['rak_id'] ?? null;
            }

            if (isset($columns['status'])) {
                $row['status'] = $dbStatus;
            }

            if ($schema['has_kondisi']) {
                $row['kondisi'] = $validated['kondisi'] ?? 'baik';
            }

            if (isset($columns['created_at'])) {
                $row['created_at'] = $now;
            }

            if (isset($columns['updated_at'])) {
                $row['updated_at'] = $now;
            }

            // Isi otomatis jika ada kolom NOT NULL lain tanpa nilai default
            foreach ($columns as $field => $meta) {
                if (array_key_exists($field, $row)) {
                    continue;
                }
                if ($meta['extra'] === 'auto_increment' || $meta['null'] || $meta['default'] !== null) {
                    continue;
                }

                if (str_contains($meta['type'], 'date') || str_contains($meta['type'], 'time')) {
                    $row[$field] = $now;
                } elseif (preg_match('/int|decimal|float|double/', $meta['type'])) {
                    $row[$field] = 0;
                } else {
                    $row[$field] = '-';
                }
            }

            $dataInsert[] = $row;
        }

        DB::transaction(function () use ($schema, $dataInsert) {
            foreach (array_chunk($dataInsert, 100) as $chunk) {
                DB::table($schema['table'])->insert($chunk);
            }
        });

        $kodeAwal  = $kodeList[0];
        $kodeAkhir = end($kodeList);

        return redirect()
            ->route('exemplars.index')
            ->with('success', "Berhasil menambahkan {$jumlah} eksemplar ({$kodeAwal} s/d {$kodeAkhir}).");
    }

    public function edit(ExemplarBook $exemplar)
    {
        $books = Book::orderBy('title')->get();
        $raks  = RakBook::orderBy('nama_rak')->get();

        return view('exemplars.edit', compact('exemplar', 'books', 'raks'));
    }

    public function update(Request $request, ExemplarBook $exemplar)
    {
        $schema     = $this->inspectTableSchema();
        $tableName  = $schema['table'];
        $kodeColumn = $schema['kode_column'];
        $rakColumn  = $schema['rak_column'];

        $inputKode = $request->input($kodeColumn)
            ?? $request->input('kode_exemplar')
            ?? $request->input('kode_eksemplar');
        $request->merge([$kodeColumn => $inputKode]);

        $validated = $request->validate([
            'book_id'   => ['required', 'integer', 'exists:' . Book::class . ',id'],
            'rak_id'    => ['nullable', 'integer', 'exists:' . RakBook::class . ',id'],
            $kodeColumn => ['required', 'string', 'max:50', 'unique:' . $tableName . ',' . $kodeColumn . ',' . $exemplar->id],
            'status'    => ['required', 'string', 'max:30'],
            'kondisi'   => ['nullable', 'string', 'max:50'],
        ]);

        $dataUpdate = [
            'book_id'   => $validated['book_id'],
            $kodeColumn => $validated[$kodeColumn],
        ];

        if ($rakColumn) {
            $dataUpdate[$rakColumn] = $validated['rak_id'] ?? null;
        }

        if (isset($schema['columns']['status'])) {
            $dataUpdate['status'] = $this->resolveStatusValue($validated['status'], $schema['columns']);
        }

        if ($schema['has_kondisi']) {
            $dataUpdate['kondisi'] = $validated['kondisi'] ?? $exemplar->kondisi;
        }

        $exemplar->update($dataUpdate);

        return redirect()
            ->route('exemplars.index')
            ->with('success', 'Data eksemplar berhasil diperbarui.');
    }

    public function destroy(ExemplarBook $exemplar)
    {
        $exemplar->delete();

        return redirect()
            ->route('exemplars.index')
            ->with('success', 'Eksemplar buku berhasil dihapus.');
    }
}