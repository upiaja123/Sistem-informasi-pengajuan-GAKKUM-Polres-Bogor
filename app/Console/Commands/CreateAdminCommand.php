<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create
                            {--name= : Full name of the administrator}
                            {--email= : Email address of the administrator}
                            {--no_hp= : Phone number (optional)}
                            {--password= : Password (min 12 chars)}';

    protected $description = 'Create an administrator account securely from the server CLI';

    public function handle(AuditLogger $auditLogger): int
    {
        $name = $this->option('name') ?: $this->ask('Nama lengkap admin');
        $email = $this->option('email') ?: $this->ask('Alamat email admin');
        $noHp = $this->option('no_hp') ?? $this->ask('Nomor HP (opsional)', '');
        $password = $this->option('password') ?: $this->secret('Kata sandi (minimal 12 karakter)');

        $passwordRule = Password::min(12)
            ->letters()
            ->numbers()
            ->symbols();

        if (app()->environment('production')) {
            $passwordRule->uncompromised();
        }

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'no_hp' => $noHp ?: null,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', $passwordRule],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->no_hp = $noHp ?: null;
        $user->password = Hash::make($password);
        $user->role = User::ROLE_ADMIN;
        $user->is_active = true;
        $user->email_verified_at = now();
        $user->consent_at = now();
        $user->save();

        $auditLogger->log('admin_created', null, $user, [
            'email' => $user->email,
            'via' => 'artisan_cli',
        ]);

        $this->info("Akun admin berhasil dibuat untuk {$user->email}.");

        return self::SUCCESS;
    }
}
