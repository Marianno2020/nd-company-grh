<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidat extends Model
{
    public const STATUTS = ['recu' => 'Reçu', 'preselectionne' => 'Présélectionné', 'entretien' => 'Entretien',
        'retenu' => 'Retenu', 'rejete' => 'Rejeté', 'embauche' => 'Embauché'];

    protected $fillable = ['nom', 'prenom', 'email', 'telephone', 'cv', 'statut', 'entretien_le', 'note', 'commentaire'];

    protected $casts = ['entretien_le' => 'datetime'];

    public function offre() { return $this->belongsTo(Offre::class); }
}
