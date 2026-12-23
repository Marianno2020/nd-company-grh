<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $fillable = ['matricule', 'nom', 'prenom', 'date_naissance', 'lieu_naissance', 'adresse', 'telephone',
        'email', 'contact_urgence', 'poste_id', 'date_embauche', 'type_contrat', 'salaire_base', 'statut', 'photo'];

    protected $casts = ['date_naissance' => 'date', 'date_embauche' => 'date'];

    public function poste() { return $this->belongsTo(Poste::class); }

    public function documents() { return $this->hasMany(DocumentEmploye::class)->latest(); }
}
