<?php

namespace App\Filament\DeskWidgets;

use App\Models\FlashNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Quick', (string) FlashNote::query()->count())
                ->description('Flashnote records')
                ->color('primary'),
        ];
    }
}
