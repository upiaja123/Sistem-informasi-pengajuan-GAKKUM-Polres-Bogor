<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create pengajuan and berkas tables and remove legacy stnk tables.
     */
    public function up(): void
    {
        Schema::dropIfExists('stnk_persyaratan_berkas');
        Schema::dropIfExists('pengaduan_stnks');

        Schema::create('pengajuan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pengajuan', 40)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Owner identity (NIK encrypted at rest)
            $table->string('nama_pemilik');
            $table->text('nik');
            $table->char('nik_hash', 64)->index();
            $table->text('alamat');
            $table->string('no_hp', 30);
            $table->string('email');

            // Vehicle details (no_pol stored normalized, e.g. F2280FKO)
            $table->string('no_pol', 15)->index();
            $table->enum('jenis', ['R2', 'R4', 'lainnya']);
            $table->string('merk', 100);
            $table->string('tipe', 100);
            $table->unsignedSmallInteger('tahun');
            $table->string('warna', 60);
            $table->string('nomor_rangka', 100)->index();
            $table->string('nomor_mesin', 100)->index();
            $table->string('nomor_bpkb', 100)->nullable();

            $table->enum('status', [
                'diajukan',
                'perbaikan_berkas',
                'dalam_verifikasi',
                'ditolak',
                'siap_terbit',
                'diterbitkan',
                'dicabut',
            ])->default('diajukan')->index();

            $table->text('catatan_perbaikan')->nullable();
            $table->timestamps();
        });

        Schema::create('berkas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
            $table->enum('jenis', [
                'surat_tidak_terdaftar_tilang',
                'foto_bpkb',
                'foto_ktp',
                'foto_kk',
            ]);
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type', 100);
            $table->char('sha256', 64);
            $table->unsignedBigInteger('size');
            $table->timestamp('uploaded_at');
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();

            $table->unique(['pengajuan_id', 'jenis']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berkas');
        Schema::dropIfExists('pengajuan');
    }
};
