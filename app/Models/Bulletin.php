<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bulletin extends Model
{
    protected $table = 'bulletins_paie';

    protected $fillable = ['employe_id', 'mois', 'details'];

    protected $casts = ['details' => 'array'];

    public function employe() { return $this->belongsTo(Employe::class); }
}
