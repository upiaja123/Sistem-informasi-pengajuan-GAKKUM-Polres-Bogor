<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Update users table for RBAC (admin, pemohon), TOTP 2FA, account locking, and UU 27/2022 consent.
     */
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user', 'admin', 'pemohon') NOT NULL DEFAULT 'pemohon'");
            DB::table('users')->where('role', 'user')->update(['role' => 'pemohon']);
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'pemohon') NOT NULL DEFAULT 'pemohon'");
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('pemohon')->change();
            });
            DB::table('users')->where('role', 'user')->update(['role' => 'pemohon']);
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('no_hp');
            }
            if (! Schema::hasColumn('users', 'two_factor_secret')) {
                $table->text('two_factor_secret')->nullable()->after('password');
            }
            if (! Schema::hasColumn('users', 'two_factor_confirmed_at')) {
                $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_secret');
            }
            if (! Schema::hasColumn('users', 'consent_at')) {
                $table->timestamp('consent_at')->nullable()->after('two_factor_confirmed_at');
            }
            if (! Schema::hasColumn('users', 'failed_login_attempts')) {
                $table->unsignedInteger('failed_login_attempts')->default(0)->after('consent_at');
            }
            if (! Schema::hasColumn('users', 'locked_until')) {
                $table->timestamp('locked_until')->nullable()->after('failed_login_attempts');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_active',
                'two_factor_secret',
                'two_factor_confirmed_at',
                'consent_at',
                'failed_login_attempts',
                'locked_until',
            ]);
        });
    }
};
