<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voiture extends Model
{
    use HasFactory;

     protected $fillable = [
        'plaque_immatriculation',
        'marque',
        'modele',
        'annee',
        'type_alimentation',
        'couleur',
        'kilometrage', // Kilométrage uniquement ici
        'prix_journalier',
        'disponible'
    ];
    
    public function locations()
    {
        return $this->hasMany(Location::class);
    }
}
