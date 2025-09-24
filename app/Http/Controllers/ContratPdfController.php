<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContratLocation;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;

class ContratPdfController extends Controller
{

     public function show(ContratLocation $contrat)
    {
         $client = $contrat->client;
        $voiture = $contrat->voiture;

        $pdf = Pdf::loadView('pdf.contrat', [
            'contrat' => $contrat,
            'client' => $client,
            'voiture' => $voiture,
            'entreprise' => config('entreprise'),
        ]);

            return $pdf->stream('contrat-location.pdf'); // Affiche dans l'onglet du navigateur
    }

    public function download(ContratLocation $contrat)
    {
        $pdf = Pdf::loadView('pdf.contrat', compact('contrat'));
        return $pdf->download('contrat-location.pdf'); // Téléchargement direct
    }
}
