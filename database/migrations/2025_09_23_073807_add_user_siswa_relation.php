<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Tambahkan kolom siswa_id ke tabel users jika belum ada
        if (!Schema::hasColumn('users', 'siswa_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('siswa_id')->nullable()->after('role_id');
                $table->foreign('siswa_id')->references('id')->on('siswa')->onDelete('set null');
            });
        }

        // Tambahkan kolom user_id ke tabel siswa jika belum ada
        if (!Schema::hasColumn('siswa', 'user_id')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
            $table->dropColumn('siswa_id');
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
