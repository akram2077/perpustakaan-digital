<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('publisher_id');
            $table->string('title', 200);
            $table->string('isbn', 20)->nullable();
            $table->year('publication_year')->nullable();
            $table->text('description')->nullable();
            $table->integer('jumlah_halaman');
            $table->string('cover_image', 255)->nullable();
            $table->enum('bahasa', ['Indonesia', 'Inggris', 'Lainnya'])->nullable()->default('Indonesia');
            $table->string('edisi', 50)->nullable();
            $table->integer('total_stok')->default(0);
            $table->integer('stok_tersedia')->default(0);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();

            $table->foreign('publisher_id', 'fk_books_publisher')
                  ->references('id')
                  ->on('publisher')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};