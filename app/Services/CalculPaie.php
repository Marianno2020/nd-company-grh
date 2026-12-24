<?php

namespace App\Services;

class CalculPaie
{
    public function __construct(private array $c) {}

    public function irsa(int $base): int
    {
        $impot = 0;
        $bas = 0;
        foreach ($this->c['irsa'] as [$haut, $taux]) {
            $impot += max(0, min($base, $haut) - $bas) * $taux;
            $bas = $haut;
        }

        return $base > $this->c['irsa'][0][0] ? (int) max($this->c['irsa_minimum'], round($impot)) : 0;
    }

    public function bulletin(int $base, int $primes, int $avances, array $m, bool $cotise): array
    {
        $c = $this->c;
        $sup = (int) round($base / $c['heures_mensuelles'] * ($m['sup'] / 60) * $c['majoration_sup']);
        $retard = $m['retard'] * $c['retard_par_minute'];
        $absence = $m['absences'] * $c['absence_jour'] + $m['demi'] * $c['absence_demi_journee'];
        $brut = max(0, $base + $primes + $sup - $retard - $absence);
        $assiette = $cotise ? min($brut, $c['plafond']) : 0;
        $cnaps = (int) round($assiette * $c['cnaps'][0]);
        $sante = (int) round($assiette * $c['sante'][0]);
        $irsa = $cotise ? $this->irsa($brut - $cnaps - $sante) : 0;

        return [
            'base' => $base, 'primes' => $primes, 'heures_sup' => $sup, 'retard' => $retard, 'absence' => $absence,
            'brut' => $brut, 'cnaps' => $cnaps, 'sante' => $sante, 'irsa' => $irsa, 'avances' => $avances,
            'net' => $brut - $cnaps - $sante - $irsa - $avances,
            'patronal' => (int) round($assiette * ($c['cnaps'][1] + $c['sante'][1] + $c['fmfp'])),
        ];
    }
}
