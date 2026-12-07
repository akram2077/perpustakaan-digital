<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('peminjaman_id');
            $table->integer('exemplar_id');
            $table->enum('status', ['dipinjam', 'dikembalikan', 'hilang', 'rusak'])->default('dipinjam');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();

            $table->foreign('peminjaman_id', 'fk_detail_peminjaman')
                  ->references('id')
                  ->on('peminjaman')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('exemplar_id', 'fk_detail_exemplar')
                  ->references('id')
                  ->on('exemplar_book')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_peminjaman');
    }
};