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
        Schema::create('jadwal_pelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('guru')->onDelete('cascade');
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->onDelete('cascade');
            $table->foreignId('waktu_mengajar_id')->constrained('waktu_mengajar')->onDelete('cascade');
            $table->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu']);
            $table->date('tanggal');
            $table->tinyInteger('bulan');
            $table->year('tahun');
            $table->enum('status', ['aktif', 'non_aktif'])->default('aktif');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            // Index untuk optimasi query
            $table->index(['hari', 'tanggal', 'waktu_mengajar_id']);
            $table->index(['guru_id', 'hari', 'tanggal']);
            $table->index(['kelas_id', 'hari', 'tanggal']);
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_pelajaran');
    }
};