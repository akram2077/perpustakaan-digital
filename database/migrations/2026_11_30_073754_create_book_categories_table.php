<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_categories', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('book_id');
            $table->integer('category_id');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();

            $table->unique(['book_id', 'category_id'], 'uq_book_category');

            $table->foreign('book_id', 'fk_bc_book')
                  ->references('id')
                  ->on('books')
                  ->onDelete('cascade');

            $table->foreign('category_id', 'fk_bc_category')
                  ->references('id')
                  ->on('categories')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_categories');
    }
};