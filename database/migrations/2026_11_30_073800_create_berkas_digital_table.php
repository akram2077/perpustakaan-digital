<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berkas_digital', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('book_id');
            $table->enum('file_format', ['PDF', 'EPUB', 'MOBI', 'TXT'])->nullable()->default('PDF');
            $table->decimal('file_size', 10, 2)->nullable()->default(0.00);
            $table->string('lokasi_berkas', 255)->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->foreign('book_id', 'fk_berkas_books')
                  ->references('id')
                  ->on('books')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas_digital');
    }
};