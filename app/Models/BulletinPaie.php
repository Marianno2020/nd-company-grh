<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulletinPaie extends Model
{
    protected $table = 'bulletins_paie';

    protected $guarded = ['id'];

    protected $casts = ['saisie' => 'array', 'detail' => 'array', 'valide' => 'boolean'];

    public function employe() { return $this->belongsTo(Employe::class); }
}
