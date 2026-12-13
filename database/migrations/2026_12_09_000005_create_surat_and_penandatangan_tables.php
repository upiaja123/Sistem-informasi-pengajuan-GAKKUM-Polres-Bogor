<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create penandatangan, nomor_surat_urut, and surat tables.
     */
    public function up(): void
    {
        Schema::create('penandatangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('pangkat', 100);
            $table->string('nrp', 50);
            $table->text('jabatan_blok');
            $table->string('signature_image_path');
            $table->char('signature_image_sha256', 64);
            $table->date('valid_from');
            $table->date('valid_to')->nullable();
            $table->boolean('is_active')->default(true);
            // Set to 1 when active, null when inactive, enforcing a single active signer at DB level.
            $table->unsignedTinyInteger('active_guard')->nullable()->unique();
            $table->timestamps();
        });

        Schema::create('nomor_surat_urut', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('last_number');
            $table->timestamps();
        });

        Schema::create('surat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->unique()->constrained('pengajuan')->cascadeOnDelete();
            $table->string('nomor_surat', 80)->unique();
            $table->date('tanggal_surat');
            $table->timestamp('tanggal_terbit');
            $table->json('penandatangan_snapshot');
            $table->char('signature_image_sha256', 64);
            $table->string('pdf_path');
            $table->char('pdf_sha256', 64);
            $table->string('qr_token', 64)->unique();
            $table->enum('status', ['aktif', 'dicabut'])->default('aktif')->index();
            $table->text('revoke_reason')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat');
        Schema::dropIfExists('nomor_surat_urut');
        Schema::dropIfExists('penandatangan');
    }
};
