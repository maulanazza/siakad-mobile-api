<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('fuzzy_results');

        Schema::create('fuzzy_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mahasiswa_id');
            $table->float('kehadiran')->comment('Persentase kehadiran 0-100');
            $table->float('nilai_tugas')->comment('Nilai tugas 0-100');
            $table->float('keaktifan_diskusi')->comment('Skor keaktifan diskusi 0-100');
            $table->double('hasil_fuzzy')->comment('Output defuzzifikasi 0-100');
            $table->string('kategori')->comment('Tidak Lulus / Perlu Perbaikan / Lulus / Sangat Lulus');
            $table->timestamps();

            $table->foreign('mahasiswa_id')
                  ->references('id')
                  ->on('mahasiswa')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuzzy_results');
    }
};
