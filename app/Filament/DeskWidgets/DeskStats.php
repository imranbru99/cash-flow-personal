<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeekCash;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Cash week', (string) WeekCash::query()->count())
                ->description('Weekcash records')
                ->color('primary'),
        ];
    }
}
