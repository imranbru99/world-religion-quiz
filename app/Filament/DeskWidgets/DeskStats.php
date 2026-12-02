<?php

namespace App\Filament\DeskWidgets;

use App\Models\WorldCard;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Quiz', (string) WorldCard::query()->count())
                ->description('Worldfaithquiz')
                ->color('primary'),
            Stat::make('Circle', (string) CircleMember::query()->count())
                ->description('Multi-faith')
                ->color('success'),
        ];
    }
}
