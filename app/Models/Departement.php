<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    protected $fillable = ['nom', 'responsable_id'];

    public function responsable() { return $this->belongsTo(User::class, 'responsable_id'); }

    public function postes() { return $this->hasMany(Poste::class)->orderBy('intitule'); }
}
