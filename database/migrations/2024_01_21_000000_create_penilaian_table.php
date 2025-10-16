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
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('mata_pelajaran_id');
            $table->unsignedBigInteger('guru_id')->nullable();
            $table->string('jenis_penilaian'); // UTS, UAS, Tugas, Quiz, dll
            $table->decimal('nilai', 5, 2); // Nilai dengan 2 desimal (0.00 - 999.99)
            $table->char('grade', 1); // A, B, C, D, E
            $table->text('catatan')->nullable();
            $table->date('tanggal_penilaian');
            $table->unsignedBigInteger('tahun_ajaran_id')->nullable();
            $table->unsignedBigInteger('semester_id')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('siswa_id')->references('id')->on('siswa')->onDelete('cascade');
            $table->foreign('mata_pelajaran_id')->references('id')->on('mata_pelajaran')->onDelete('cascade');
            $table->foreign('guru_id')->references('id')->on('guru')->onDelete('set null');
            $table->foreign('tahun_ajaran_id')->references('id')->on('master_data')->onDelete('set null');
            $table->foreign('semester_id')->references('id')->on('master_data')->onDelete('set null');

            // Indexes for better performance
            $table->index(['siswa_id', 'mata_pelajaran_id']);
            $table->index('tanggal_penilaian');
            $table->index('jenis_penilaian');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('penilaian');
    }
};