<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemeriksaanRegister extends Model
{
    use HasFactory;

    public const HASIL_TERDAFTAR = 'terdaftar';
    public const HASIL_TIDAK_TERDAFTAR = 'tidak_terdaftar';

    protected $table = 'pemeriksaan_register';

    protected $fillable = [
        'pengajuan_id',
        'hasil',
        'sistem_diperiksa',
        'tanggal_pemeriksaan',
        'checked_by',
        'catatan',
        'bukti_path',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemeriksaan' => 'date',
        ];
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function checker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
