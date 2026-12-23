<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poste extends Model
{
    protected $fillable = ['intitule', 'departement_id'];

    public function departement() { return $this->belongsTo(Departement::class); }
}
