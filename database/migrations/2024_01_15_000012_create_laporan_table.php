<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_laporan'); // guru, siswa, keuangan, kehadiran
            $table->string('judul_laporan');
            $table->text('deskripsi')->nullable();
            $table->json('data_laporan'); // menyimpan data laporan dalam format JSON
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->foreignId('dibuat_oleh')->constrained('users');
            $table->enum('status', ['draft', 'final'])->default('draft');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('laporan');
    }
};