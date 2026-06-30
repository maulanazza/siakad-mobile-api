<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa');
            $table->foreignId('jadwal_kuliah_id')->constrained('jadwal_kuliahs');
            $table->string('semester');
            $table->string('tahun_ajaran');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('krs'); }
};