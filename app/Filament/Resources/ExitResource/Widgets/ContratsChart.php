<?php

namespace App\Filament\Resources\ExitResource\Widgets;

use Filament\Widgets\ChartWidget;

class ContratsChart extends ChartWidget
{
    protected static ?string $heading = 'Chart';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
