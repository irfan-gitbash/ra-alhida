<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tahun_akademik', function (Blueprint $table) {
            $table->string('tahun', 9)->after('id'); // Format: 2023/2024
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('tidak_aktif')->after('tahun');
            $table->date('tanggal_mulai')->after('status');
            $table->date('tanggal_selesai')->after('tanggal_mulai');
            $table->text('keterangan')->nullable()->after('tanggal_selesai');
        });
    }

    public function down()
    {
        Schema::table('tahun_akademik', function (Blueprint $table) {
            $table->dropColumn(['tahun', 'status', 'tanggal_mulai', 'tanggal_selesai', 'keterangan']);
        });
    }
};
