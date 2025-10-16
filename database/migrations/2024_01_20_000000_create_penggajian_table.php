<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('penggajian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('guru')->onDelete('cascade');
            $table->decimal('gaji_pokok', 15, 2);
            $table->tinyInteger('periode_bulan'); // 1-12
            $table->year('periode_tahun');
            $table->enum('status', ['pending', 'dibayar'])->default('pending');
            $table->date('tanggal_bayar')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Index untuk optimasi query
            $table->index(['guru_id', 'periode_bulan', 'periode_tahun']);
            $table->unique(['guru_id', 'periode_bulan', 'periode_tahun'], 'unique_guru_periode');
        });
    }

    public function down()
    {
        Schema::dropIfExists('penggajian');
    }
};