<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sanction extends Model
{
    protected $fillable = ['employe_id', 'user_id', 'type', 'date_fait', 'motif', 'justificatif'];

    protected $casts = ['date_fait' => 'date'];

    public function employe() { return $this->belongsTo(Employe::class); }
}
