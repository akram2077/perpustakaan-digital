<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('kode_pengembalian', 50);
            $table->integer('peminjaman_id')->unique('peminjaman_id');
            $table->integer('user_id');
            $table->dateTime('waktu_kembali');
            $table->integer('terlambat_hari')->default(0);
            $table->text('catatan')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();

            $table->foreign('peminjaman_id', 'fk_pengembalian_peminjaman')
                  ->references('id')
                  ->on('peminjaman')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('user_id', 'fk_pengembalian_user')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};