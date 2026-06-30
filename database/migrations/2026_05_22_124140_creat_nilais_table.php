<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('krs_id')->constrained('krs');
            $table->float('tugas')->default(0);
            $table->float('uts')->default(0);
            $table->float('uas')->default(0);
            $table->float('nilai_akhir')->default(0);
            $table->string('grade')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('nilais'); }
};