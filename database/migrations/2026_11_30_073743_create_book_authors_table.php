<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_authors', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('book_id');
            $table->integer('author_id');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();

            $table->unique(['book_id', 'author_id'], 'uq_book_author');

            $table->foreign('book_id', 'fk_ba_book')
                  ->references('id')
                  ->on('books')
                  ->onDelete('cascade');

            $table->foreign('author_id', 'fk_ba_author')
                  ->references('id')
                  ->on('authors')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_authors');
    }
};