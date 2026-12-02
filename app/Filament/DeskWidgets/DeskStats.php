<?php

namespace App\Filament\DeskWidgets;

use App\Models\EasyTodo;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Easy', (string) EasyTodo::query()->count())
                ->description('Easydo records')
                ->color('primary'),
        ];
    }
}
