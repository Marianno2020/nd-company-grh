<?php

namespace App\Services;

use DateTimeImmutable;

class CalculPresence
{
    public function __construct(private array $h) {}

    public function ouvre(string $date): bool
    {
        return in_array((int) (new DateTimeImmutable($date))->format('N'), $this->h['jours_ouvres'])
            && ! in_array($date, $this->h['feries']);
    }

    /** @return array{travail:int, retard:int, sup:int, statut:string} */
    public function jour(string $date, array $p): array
    {
        $ouvre = $this->ouvre($date);
        $travail = $retard = $sup = 0;
        $incomplet = false;
        $sessions = 0;

        foreach (['matin', 'apres_midi'] as $s) {
            $a = $this->minutes($p["arrivee_{$s}"] ?? null);
            $d = $this->minutes($p["depart_{$s}"] ?? null);

            if ($a !== null && $ouvre) {
                $ecart = $a - $this->minutes($this->h[$s][0]);
                $retard += $ecart > $this->h['tolerance'] ? $ecart : 0;
            }
            if ($a !== null && $d !== null) {
                $travail += max(0, $d - $a);
                $sessions++;
                if ($s === 'apres_midi' && $ouvre) {
                    $sup += max(0, $d - max($a, $this->minutes($this->h['debut_sup'])));
                }
            } elseif ($a !== null || $d !== null) {
                $incomplet = true;
            }
        }

        if (! $ouvre) {
            $sup = $travail;
        }

        $sup = intdiv($sup + 30, 60) * 60; // à partir de 30 min : 1 h

        $statut = match (true) {
            $incomplet => 'À compléter',
            $sessions === 0 && ! empty($p['justifie']) => 'Absence justifiée',
            $sessions === 0 => $ouvre ? 'Absence injustifiée' : 'Repos',
            $sessions === 1 && $ouvre => 'Journée partielle',
            $retard > 0 => 'Retard',
            default => 'Présent',
        };

        return compact('travail', 'retard', 'sup', 'statut');
    }

    public static function format(int $min): string
    {
        return sprintf('%dh%02d', intdiv($min, 60), $min % 60);
    }

    private function minutes(?string $heure): ?int
    {
        if (! $heure) {
            return null;
        }
        [$h, $m] = explode(':', $heure);

        return $h * 60 + (int) $m;
    }
}
