<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 
        'adresse', 
        'telephone', 
        'email', 
        'date_de_naissance', 
        'ville_id',
        'user_id'

    ];

    public function etudiantHasVille() {
        return $this->belongsTo(\App\Models\Ville::class, 'ville_id');
    }    
}