<?php

namespace App\Console\Commands;

use App\Models\ContratLocation;
use Illuminate\Console\Command;

class UpdateContratsTotal extends Command
{
    protected $signature = 'contrats:update-total';
    protected $description = 'Met à jour le montant total de tous les contrats';
    protected $commands = [
    \App\Console\Commands\UpdateContratsTotal::class,
              ];

    public function handle()
    {
        $this->info('Début de la mise à jour des montants...');
        
        ContratLocation::with('voiture')->chunk(100, function ($contrats) {
            foreach ($contrats as $contrat) {
                if ($contrat->voiture && $contrat->date_debut && $contrat->date_fin) {
                    $jours = $contrat->date_debut->diffInDays($contrat->date_fin);
                    $contrat->total_montant = $contrat->voiture->prix_journalier * $jours;
                    $contrat->save();
                    $this->line("Contrat #{$contrat->id} mis à jour : {$jours} jours × {$contrat->voiture->prix_journalier} FCFA = {$contrat->total_montant} FCFA");
                }
            }
        });

        $this->info('Mise à jour terminée avec succès !');
    }
}