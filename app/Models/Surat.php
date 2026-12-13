<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Surat extends Model
{
    use HasFactory;

    public const STATUS_AKTIF = 'aktif';
    public const STATUS_DICABUT = 'dicabut';

    protected $table = 'surat';

    protected $fillable = [
        'pengajuan_id',
        'nomor_surat',
        'tanggal_surat',
        'tanggal_terbit',
        'penandatangan_snapshot',
        'signature_image_sha256',
        'pdf_path',
        'pdf_sha256',
        'qr_token',
        'status',
        'revoke_reason',
        'revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'tanggal_terbit' => 'datetime',
            'penandatangan_snapshot' => 'array',
            'revoked_at' => 'datetime',
        ];
    }

    public function isRevoked(): bool
    {
        return $this->status === self::STATUS_DICABUT;
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(Pengajuan::class);
    }
}
