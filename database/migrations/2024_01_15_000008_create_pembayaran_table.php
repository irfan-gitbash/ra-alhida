<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa');
            $table->string('jenis_pembayaran'); // SPP, Uang Pangkal, Seragam, dll
            $table->decimal('jumlah', 12, 2);
            $table->date('tanggal_pembayaran')->nullable(); // Ubah menjadi nullable
            $table->date('tanggal_jatuh_tempo');
            $table->enum('status', ['pending', 'paid', 'overdue'])->default('pending');
            $table->string('metode_pembayaran')->nullable(); // cash, transfer, dll
            $table->string('bukti_pembayaran')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('tahun_ajaran_id')->constrained('master_data');
            $table->foreignId('semester_id')->constrained('master_data');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembayaran');
    }
};