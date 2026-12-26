<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    protected $table = 'offres_emploi';

    protected $fillable = ['poste_id', 'titre', 'description', 'date_limite', 'publiee'];

    protected $casts = ['date_limite' => 'date', 'publiee' => 'boolean'];

    public function poste() { return $this->belongsTo(Poste::class); }

    public function candidats() { return $this->hasMany(Candidat::class, 'offre_id')->latest(); }
}
