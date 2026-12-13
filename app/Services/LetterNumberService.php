<?php

namespace App\Services;

use App\Models\NomorSuratUrut;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class LetterNumberService
{
    private const ROMAN_MONTHS = [
        1 => 'I',
        2 => 'II',
        3 => 'III',
        4 => 'IV',
        5 => 'V',
        6 => 'VI',
        7 => 'VII',
        8 => 'VIII',
        9 => 'IX',
        10 => 'X',
        11 => 'XI',
        12 => 'XII',
    ];

    public function toRomanMonth(int $month): string
    {
        return self::ROMAN_MONTHS[$month] ?? throw new \InvalidArgumentException("Invalid month: {$month}");
    }

    public function formatNumber(int $sequence, CarbonInterface $tanggalSurat): string
    {
        $roman = $this->toRomanMonth((int) $tanggalSurat->format('n'));
        $year = $tanggalSurat->format('Y');

        return "B/{$sequence}/{$roman}/{$year}/Lantas";
    }

    /**
     * Preview the next letter number without locking or incrementing the sequence counter.
     */
    public function previewNextNumber(CarbonInterface $tanggalSurat): string
    {
        $row = NomorSuratUrut::query()->first();
        $lastNumber = $row ? $row->last_number : (int) config('lantas.letter_sequence_start', 974);

        return $this->formatNumber($lastNumber + 1, $tanggalSurat);
    }

    /**
     * Atomically allocate and increment the continuous letter sequence inside a transaction.
     * Never resets across years; rolls back automatically if the outer transaction fails.
     */
    public function allocateNextNumber(CarbonInterface $tanggalSurat): string
    {
        $allocate = function () use ($tanggalSurat): string {
            $row = NomorSuratUrut::query()->lockForUpdate()->first();

            if (! $row) {
                $row = NomorSuratUrut::create([
                    'last_number' => (int) config('lantas.letter_sequence_start', 974),
                ]);
                $row = NomorSuratUrut::whereKey($row->id)->lockForUpdate()->firstOrFail();
            }

            $row->last_number = $row->last_number + 1;
            $row->save();

            return $this->formatNumber($row->last_number, $tanggalSurat);
        };

        if (DB::transactionLevel() > 0) {
            return $allocate();
        }

        return DB::transaction($allocate);
    }
}
