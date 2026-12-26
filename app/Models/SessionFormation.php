<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionFormation extends Model
{
    protected $table = 'sessions_formation';

    protected $fillable = ['date_debut', 'date_fin', 'lieu'];

    protected $casts = ['date_debut' => 'date', 'date_fin' => 'date'];

    public function formation() { return $this->belongsTo(Formation::class); }

    public function participations() { return $this->hasMany(Participation::class, 'session_id'); }
}
