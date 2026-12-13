<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Drop the accident complaint tables as the module is removed.
     */
    public function up(): void
    {
        Schema::dropIfExists('kecelakaan_messages');
        Schema::dropIfExists('pengaduan_kecelakaans');
    }

    /**
     * Reverse the migrations (not supported; module permanently removed).
     */
    public function down(): void
    {
        // Intentionally left empty: accident complaint module has been permanently removed.
    }
};
