<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exemplar_book', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('book_id');
            $table->integer('rak_id')->nullable();
            $table->string('copy_code', 50)->unique('copy_code');
            $table->enum('status', ['available', 'borrowed', 'maintenance', 'lost'])->default('available');
            $table->string('book_condition', 50)->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();

            $table->foreign('book_id', 'fk_exemplar_books')
                  ->references('id')
                  ->on('books')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('rak_id', 'fk_exemplar_rak')
                  ->references('id')
                  ->on('rak_book')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exemplar_book');
    }
};