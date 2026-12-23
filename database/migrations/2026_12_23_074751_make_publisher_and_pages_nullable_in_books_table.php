<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $idColumn = DB::selectOne("SHOW COLUMNS FROM `publisher` WHERE Field = 'id'");
        $columnType = $idColumn->Type ?? 'int unsigned';

        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign('fk_books_publisher');
        });

        DB::statement("ALTER TABLE `books` MODIFY `publisher_id` {$columnType} NULL");

        Schema::table('books', function (Blueprint $table) {
            $table->integer('jumlah_halaman')->nullable()->change();
            $table->foreign('publisher_id', 'fk_books_publisher')
                  ->references('id')
                  ->on('publisher')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        $idColumn = DB::selectOne("SHOW COLUMNS FROM `publisher` WHERE Field = 'id'");
        $columnType = $idColumn->Type ?? 'int unsigned';

        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign('fk_books_publisher');
        });

        DB::statement("ALTER TABLE `books` MODIFY `publisher_id` {$columnType} NOT NULL");

        Schema::table('books', function (Blueprint $table) {
            $table->integer('jumlah_halaman')->nullable(false)->change();
            $table->foreign('publisher_id', 'fk_books_publisher')
                  ->references('id')
                  ->on('publisher');
        });
    }
};