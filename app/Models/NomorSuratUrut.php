<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NomorSuratUrut extends Model
{
    protected $table = 'nomor_surat_urut';

    protected $fillable = [
        'last_number',
    ];

    protected function casts(): array
    {
        return [
            'last_number' => 'integer',
        ];
    }
}
