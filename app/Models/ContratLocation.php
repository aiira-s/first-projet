<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContratLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'voiture_id',
        'date_debut',
        'date_fin',
        'total_montant',
    ];
    
    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime'
    ];

          protected static function booted()
          {
                    static::saving(function ($contrat) {
                     if ($contrat->voiture && $contrat->date_debut && $contrat->date_fin) {
                      $contrat->total_montant = $contrat->voiture->prix_journalier * 
                                    $contrat->date_debut->diffInDays($contrat->date_fin);
                  }
               });
           }

    // Ajoutez cet accessor
    public function getPrixJournalierAttribute()
    {
    return $this->voiture->prix_journalier ?? 0;
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    
    public function voiture()
    {
        return $this->belongsTo(Voiture::class);
    }
    
    // Accessor pour le nombre de jours
    public function getNombreJoursAttribute()
    {
        return $this->date_debut->diffInDays($this->date_fin);
    }
}
