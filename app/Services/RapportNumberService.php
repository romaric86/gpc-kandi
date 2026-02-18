<?php

namespace App\Services;

use App\Models\RapportSequence;
use Illuminate\Support\Facades\DB;

class RapportNumberService
{
    /**
     * Génère un numéro unique : TYPE/ANNEE/0001
     * Exemple: BIENS/2026/0001
     */
    public static function next(string $type, ?int $annee = null): string
    {
        $annee = $annee ?: (int) now()->format('Y');
        $type = strtoupper(trim($type));

        return DB::transaction(function () use ($type, $annee) {
            $seq = RapportSequence::query()->lockForUpdate()->firstOrCreate(
                ['type' => $type, 'annee' => $annee],
                ['last_number' => 0]
            );

            $seq->last_number = (int) $seq->last_number + 1;
            $seq->save();

            return sprintf('%s/%d/%04d', $type, $annee, $seq->last_number);
        });
    }
}
