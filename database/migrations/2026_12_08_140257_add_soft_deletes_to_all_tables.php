<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    $tables = ['users', 'roles', 'books', 'exemplar_book', 'rak_book', 'berkas_digital', 'authors', 'categories', 'publishers'];

    foreach ($tables as $table) {
        if (Schema::hasTable($table) && !Schema::hasColumn($table, 'deleted_at')) {
            Schema::table($table, function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('all_tables', function (Blueprint $table) {
            //
        });
    }
};
