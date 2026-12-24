<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $fillable = ['matricule', 'nom', 'prenom', 'date_naissance', 'lieu_naissance', 'adresse', 'telephone',
        'email', 'contact_urgence', 'poste_id', 'date_embauche', 'type_contrat', 'salaire_base', 'statut', 'photo', 'categorie', 'type_stage'];

    protected $casts = ['date_naissance' => 'date', 'date_embauche' => 'date'];

    // La date de départ est enregistrée au moment de l'archivage
    protected static function booted(): void
    {
        static::saving(function (Employe $e) {
            if ($e->isDirty('statut')) {
                $e->date_depart = $e->statut === 'archive' ? now('Indian/Antananarivo')->toDateString() : null;
            }
        });
    }

    public function scopeDeSociete($requete, $id)
    {
        return $requete->when($id, fn ($r) => $r->whereHas('poste.departement', fn ($d) => $d->where('societe_id', $id)));
    }

    public function poste() { return $this->belongsTo(Poste::class); }

    public function documents() { return $this->hasMany(DocumentEmploye::class)->latest(); }
}
