<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pengajuan extends Model
{
    use HasFactory;

    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_PERBAIKAN_BERKAS = 'perbaikan_berkas';
    public const STATUS_DALAM_VERIFIKASI = 'dalam_verifikasi';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_SIAP_TERBIT = 'siap_terbit';
    public const STATUS_DITERBITKAN = 'diterbitkan';
    public const STATUS_DICABUT = 'dicabut';

    protected $table = 'pengajuan';

    protected $fillable = [
        'nomor_pengajuan',
        'user_id',
        'nama_pemilik',
        'nik',
        'nik_hash',
        'alamat',
        'no_hp',
        'email',
        'no_pol',
        'jenis',
        'merk',
        'tipe',
        'tahun',
        'warna',
        'nomor_rangka',
        'nomor_mesin',
        'nomor_bpkb',
        'status',
        'catatan_perbaikan',
    ];

    protected function casts(): array
    {
        return [
            'nik' => 'encrypted',
            'tahun' => 'integer',
        ];
    }

    public static function normalizePlate(string $plate): string
    {
        return preg_replace('/[\s-]+/', '', strtoupper(trim($plate))) ?? '';
    }

    public static function formatPlate(string $normalizedPlate): string
    {
        $clean = self::normalizePlate($normalizedPlate);

        if (preg_match('/^([A-Z]{1,2})(\d{1,4})([A-Z]{1,3})$/', $clean, $matches)) {
            return "{$matches[1]}-{$matches[2]}-{$matches[3]}";
        }

        return $clean;
    }

    public static function hashNik(string $nik): string
    {
        $key = (string) config('lantas.nik_hmac_key', config('app.key'));

        return hash_hmac('sha256', trim($nik), $key);
    }

    public function getFormattedNoPolAttribute(): string
    {
        return self::formatPlate($this->no_pol);
    }

    public function getMaskedNikAttribute(): string
    {
        $nik = (string) $this->nik;
        $length = strlen($nik);

        if ($length <= 4) {
            return str_repeat('*', $length);
        }

        return str_repeat('*', $length - 4).substr($nik, -4);
    }

    public function isEditableByPemohon(): bool
    {
        return in_array($this->status, [
            self::STATUS_DIAJUKAN,
            self::STATUS_PERBAIKAN_BERKAS,
        ], true);
    }

    public function hasAllRequiredDocuments(): bool
    {
        $required = Berkas::REQUIRED_TYPES;
        $uploaded = $this->berkas()
            ->whereNull('deleted_at')
            ->pluck('jenis')
            ->all();

        return count(array_intersect($required, $uploaded)) === count($required);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_DIAJUKAN => 'Diajukan',
            self::STATUS_PERBAIKAN_BERKAS => 'Perbaikan Berkas',
            self::STATUS_DALAM_VERIFIKASI => 'Dalam Verifikasi',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_SIAP_TERBIT => 'Siap Terbit',
            self::STATUS_DITERBITKAN => 'Diterbitkan',
            self::STATUS_DICABUT => 'Dicabut',
            default => ucfirst(str_replace('_', ' ', (string) $this->status)),
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            self::STATUS_DIAJUKAN => 'bg-amber-100 text-amber-800',
            self::STATUS_PERBAIKAN_BERKAS => 'bg-orange-100 text-orange-800',
            self::STATUS_DALAM_VERIFIKASI => 'bg-blue-100 text-blue-800',
            self::STATUS_DITOLAK => 'bg-rose-100 text-rose-800',
            self::STATUS_SIAP_TERBIT => 'bg-indigo-100 text-indigo-800',
            self::STATUS_DITERBITKAN => 'bg-emerald-100 text-emerald-800',
            self::STATUS_DICABUT => 'bg-slate-200 text-slate-800',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function berkas(): HasMany
    {
        return $this->hasMany(Berkas::class);
    }

    public function pemeriksaanRegisters(): HasMany
    {
        return $this->hasMany(PemeriksaanRegister::class)->latest();
    }

    public function latestPemeriksaanRegister(): HasOne
    {
        return $this->hasOne(PemeriksaanRegister::class)->latestOfMany();
    }

    public function surat(): HasOne
    {
        return $this->hasOne(Surat::class);
    }
}
