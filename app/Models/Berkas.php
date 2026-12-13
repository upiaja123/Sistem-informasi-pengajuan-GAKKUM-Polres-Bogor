<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Berkas extends Model
{
    use HasFactory;

    public const TYPE_TILANG = 'surat_tidak_terdaftar_tilang';
    public const TYPE_BPKB = 'foto_bpkb';
    public const TYPE_KTP = 'foto_ktp';
    public const TYPE_KK = 'foto_kk';

    public const REQUIRED_TYPES = [
        self::TYPE_TILANG,
        self::TYPE_BPKB,
        self::TYPE_KTP,
        self::TYPE_KK,
    ];

    protected $table = 'berkas';

    protected $fillable = [
        'pengajuan_id',
        'jenis',
        'path',
        'original_name',
        'mime_type',
        'sha256',
        'size',
        'uploaded_at',
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'uploaded_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public static function labelForType(string $type): string
    {
        return match ($type) {
            self::TYPE_TILANG => 'Surat Tidak Terdaftar Tilang (Unit Tilang)',
            self::TYPE_BPKB => 'Foto / Scan BPKB',
            self::TYPE_KTP => 'Foto / Scan KTP Pemilik',
            self::TYPE_KK => 'Foto / Scan Kartu Keluarga (KK)',
            default => $type,
        };
    }

    public function label(): string
    {
        return self::labelForType($this->jenis);
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(Pengajuan::class);
    }
}
