<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeConge extends Model
{
    protected $table = 'demandes_conges';

    protected $guarded = ['id'];

    protected $casts = ['date_debut' => 'date', 'date_fin' => 'date'];

    public const STATUTS = ['attente_chef' => 'Attente chef', 'attente_rh' => 'Attente RH',
        'validee' => 'Validée', 'rejetee' => 'Rejetée', 'annulee' => 'Annulée'];

    public function employe() { return $this->belongsTo(Employe::class); }

    public static function solde(int $employeId, int $annee): array
    {
        $q = fn (array $statuts) => (int) static::where('employe_id', $employeId)->where('type', 'annuel')
            ->whereYear('date_debut', $annee)->whereIn('statut', $statuts)->sum('jours');
        $pris = $q(['validee']);
        $attente = $q(['attente_chef', 'attente_rh']);

        return ['pris' => $pris, 'attente' => $attente, 'disponible' => config('conges.jours_par_an') - $pris - $attente];
    }
}
