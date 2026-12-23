<?php

namespace App\Services;

use DateTimeImmutable;

class DecompteConges
{
    public static function jours(string $debut, string $fin, string $mode, array $ouvres, array $feries): int
    {
        $total = 0;
        for ($d = new DateTimeImmutable($debut); $d->format('Y-m-d') <= $fin; $d = $d->modify('+1 day')) {
            if ($mode === 'calendaires'
                || (in_array((int) $d->format('N'), $ouvres) && ! in_array($d->format('Y-m-d'), $feries))) {
                $total++;
            }
        }

        return $total;
    }
}
