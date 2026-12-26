<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    protected $fillable = ['titre', 'formateur'];

    public function sessions() { return $this->hasMany(SessionFormation::class)->latest('date_debut'); }
}
