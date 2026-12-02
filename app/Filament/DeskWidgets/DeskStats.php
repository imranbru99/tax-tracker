<?php

namespace App\Filament\DeskWidgets;

use App\Models\TaxSetAside;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Tax', (string) TaxSetAside::query()->count())
                ->description('Taxpot records')
                ->color('primary'),
        ];
    }
}
