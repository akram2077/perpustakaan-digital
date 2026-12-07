<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('denda', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('detail_pengembalian_id')->nullable();
            $table->enum('jenis_denda', ['keterlambatan', 'buku_rusak', 'buku_hilang', 'lainnya'])->default('keterlambatan');
            $table->decimal('jumlah_denda', 10, 2);
            $table->decimal('jumlah_dibayar', 10, 2)->default(0.00);
            $table->enum('status_pembayaran', ['belum_dibayar', 'sebagian', 'lunas'])->default('belum_dibayar');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();

            $table->foreign('detail_pengembalian_id', 'fk_denda_pengembalian')
                  ->references('id')
                  ->on('detail_pengembalian')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('denda');
    }
};