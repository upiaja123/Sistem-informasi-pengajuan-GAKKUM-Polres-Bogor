<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penandatangan extends Model
{
    use HasFactory;

    public const DEFAULT_JABATAN_BLOK = "a.n. KASAT LANTAS POLRES BOGOR\nKANIT GAKKUM\nu.b.\nBAMIN GAKKUM";

    protected $table = 'penandatangan';

    protected $fillable = [
        'nama',
        'pangkat',
        'nrp',
        'jabatan_blok',
        'signature_image_path',
        'signature_image_sha256',
        'valid_from',
        'valid_to',
        'is_active',
        'active_guard',
    ];

    protected function casts(): array
    {
        return [
            'valid_from' => 'date',
            'valid_to' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function toSnapshotArray(): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'pangkat' => $this->pangkat,
            'nrp' => $this->nrp,
            'jabatan_blok' => $this->jabatan_blok,
            'signature_image_path' => $this->signature_image_path,
            'signature_image_sha256' => $this->signature_image_sha256,
        ];
    }
}
