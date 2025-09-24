<?php

namespace App\Filament\Widgets;

use Filament\Widgets\LineChartWidget;
use App\Models\Voiture;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class VoitureChart extends LineChartWidget
{
    protected static ?string $heading = 'Nouvelles voitures par mois';
    protected static bool $isLazy = false;
    protected static ?int $sort = 1; // Plus petit chiffre = plus haut dans la liste


    protected function getData(): array
    {
        $data = Voiture::query()
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        // Génère les données pour les 12 mois (même si vides)
        $labels = [];
        $values = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = Carbon::create()->month($i)->format('F'); // nom du mois
            $values[] = $data->get($i, 0); // valeur ou 0
        }

        return [
            'datasets' => [
                [
                    'label' => 'Voitures enregistrées',
                    'data' => $values,
                    'fill' => true,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59,130,246,0.3)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line'; // courbe
    }
}
