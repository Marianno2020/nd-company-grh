<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contrat extends Model
{
    protected $fillable = ['employe_id', 'parent_id', 'nature', 'type', 'date_debut', 'date_fin', 'observation', 'fichier', 'archive'];

    protected $casts = ['date_debut' => 'date', 'date_fin' => 'date', 'archive' => 'boolean'];

    public function employe() { return $this->belongsTo(Employe::class); }

    // Contrats non archivés qui expirent bientôt ou sont déjà expirés
    public function scopeAlerte($requete)
    {
        $limite = now('Indian/Antananarivo')->addDays(config('contrats.alerte_jours'))->toDateString();

        return $requete->where('archive', false)->where('nature', '!=', 'avenant')
            ->whereNotNull('date_fin')->where('date_fin', '<=', $limite);
    }

    public function etat(): string
    {
        $aujourdhui = now('Indian/Antananarivo')->toDateString();

        return match (true) {
            $this->archive => 'Archivé',
            $this->nature === 'avenant' || ! $this->date_fin => 'En cours',
            $this->date_fin->toDateString() < $aujourdhui => 'Expiré',
            $this->date_fin->toDateString() <= now('Indian/Antananarivo')->addDays(config('contrats.alerte_jours'))->toDateString() => 'Expire bientôt',
            default => 'En cours',
        };
    }
}
