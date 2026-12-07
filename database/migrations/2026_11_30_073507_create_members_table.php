<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id');
            $table->string('no_kartu_anggota', 30)->unique('no_kartu_anggota');
            $table->string('no_telepon', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->integer('maksimal_peminjaman')->nullable()->default(3);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();

            $table->foreign('user_id', 'fk_members_user')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};