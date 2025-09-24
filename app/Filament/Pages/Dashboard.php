<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\ContratChart;
use App\Filament\Widgets\VoitureChart;


class Dashboard extends BaseDashboard 
{
    // Tu peux personnaliser ici la méthode `getWidgets()` si besoin
     protected static ?string $navigationIcon = 'heroicon-o-home';

    // Configuration des widgets
    protected function getHeaderWidgets(): array

     {
        return [
                // VoitureChart::class,
               //ContratChart::class,
        
        ];
    }
}