<?php

namespace App\Filament\DeskWidgets;

use App\Models\MoneyMove;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Money', (string) MoneyMove::query()->count())
                ->description('Purse records')
                ->color('primary'),
        ];
    }
}
