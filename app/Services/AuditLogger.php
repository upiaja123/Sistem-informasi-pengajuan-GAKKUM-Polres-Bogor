<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditLogger
{
    private const REDACTED_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        'nik',
        'two_factor_secret',
        'token',
        'secret',
    ];

    /**
     * Record a security or domain audit event without exposing sensitive data.
     *
     * @param  array<string, mixed>  $meta
     */
    public function log(
        string $action,
        ?User $actor = null,
        ?Model $target = null,
        array $meta = [],
        ?string $ip = null
    ): AuditLog {
        $resolvedIp = $ip ?? $this->resolveRequestIp();

        return AuditLog::create([
            'actor_id' => $actor?->id,
            'action' => $action,
            'target_type' => $target ? $target->getMorphClass() : null,
            'target_id' => $target?->getKey(),
            'meta' => $this->sanitizeMeta($meta),
            'ip' => $resolvedIp,
            'created_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $meta
     * @return array<string, mixed>
     */
    private function sanitizeMeta(array $meta): array
    {
        $sanitized = [];

        foreach ($meta as $key => $value) {
            if (in_array(strtolower((string) $key), self::REDACTED_KEYS, true)) {
                $sanitized[$key] = '[REDACTED]';
                continue;
            }

            $sanitized[$key] = is_array($value) ? $this->sanitizeMeta($value) : $value;
        }

        return $sanitized;
    }

    private function resolveRequestIp(): ?string
    {
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return '127.0.0.1';
        }

        $request = request();

        return $request instanceof Request ? $request->ip() : null;
    }
}
