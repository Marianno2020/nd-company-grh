<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentEmploye extends Model
{
    protected $table = 'documents_employes';

    protected $fillable = ['nom', 'chemin'];
}
