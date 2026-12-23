<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    public const HEURES = ['arrivee_matin', 'depart_matin', 'arrivee_apres_midi', 'depart_apres_midi'];

    protected $fillable = ['employe_id', 'date', 'arrivee_matin', 'depart_matin',
        'arrivee_apres_midi', 'depart_apres_midi', 'justifie', 'motif'];
}
