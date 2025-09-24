<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Client extends Model
{
    use SoftDeletes;
    use HasFactory;

     protected $fillable = [
        'nom', 
        'prenoms',
        'numero_cni',
        'photo_cni',
        'contact_principal',
        'contact_secondaire'
    ];

    protected static function booted()
{
    static::deleted(function (Client $client) {
        if ($client->photo_cni) {
            Storage::disk('public')->delete($client->photo_cni);
        }
    });
}

    public function locations()
    {
        return $this->hasMany(\App\Models\Location::class);
    }
    
    public function getNomCompletAttribute()
    {
        return $this->nom.' '.$this->prenoms;
    }

    public function fichiers()
    {
    return $this->hasMany(Fichier::class); // Supposant que vous avez un modèle Fichier
    }
}
