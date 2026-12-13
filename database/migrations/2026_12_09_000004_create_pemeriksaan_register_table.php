<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create pemeriksaan_register table for manual accident register verification records.
     */
    public function up(): void
    {
        Schema::create('pemeriksaan_register', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
            $table->enum('hasil', ['terdaftar', 'tidak_terdaftar']);
            $table->string('sistem_diperiksa');
            $table->date('tanggal_pemeriksaan');
            $table->foreignId('checked_by')->constrained('users')->restrictOnDelete();
            $table->text('catatan')->nullable();
            $table->string('bukti_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_register');
    }
};
