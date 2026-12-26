<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participation extends Model
{
    protected $fillable = ['employe_id', 'present', 'note', 'certificat'];

    protected $casts = ['present' => 'boolean'];

    public function employe() { return $this->belongsTo(Employe::class); }

    public function session() { return $this->belongsTo(SessionFormation::class, 'session_id'); }
}
