<?php

namespace App\Filament\Widgets;

use Filament\Widgets\LineChartWidget;
use App\Models\ContratLocation;
use Filament\Forms;
use Carbon\Carbon;



class ContratChart extends LineChartWidget
{
    protected static ?string $heading = 'Contrats signés par mois';
    protected static bool $isLazy = false;
    protected static ?int $sort = 2; // Chiffre plus grand = plus bas dans la liste
    

    protected function getData(): array
    {
        $data = ContratLocation::query()
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        $labels = [];
        $values = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = Carbon::create()->month($i)->format('F');
            $values[] = $data->get($i, 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Contrats signés',
                    'data' => $values,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16,185,129,0.3)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
