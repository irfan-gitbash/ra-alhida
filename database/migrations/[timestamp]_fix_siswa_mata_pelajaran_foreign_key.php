<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Drop existing foreign key constraint
            $table->dropForeign(['mata_pelajaran_id']);
            
            // Add new foreign key constraint to mata_pelajaran table
            $table->foreign('mata_pelajaran_id')
                  ->references('id')
                  ->on('mata_pelajaran')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Drop the new foreign key constraint
            $table->dropForeign(['mata_pelajaran_id']);
            
            // Restore original foreign key constraint to master_data
            $table->foreign('mata_pelajaran_id')
                  ->references('id')
                  ->on('master_data')
                  ->onDelete('set null');
        });
    }
};