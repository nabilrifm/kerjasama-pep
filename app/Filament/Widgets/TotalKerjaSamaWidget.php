<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

use App\Models\Partnership;

class TotalKerjaSamaWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getColumns(): int
    {
        return 1;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Kerja Sama', Partnership::count())
                ->icon('heroicon-o-briefcase')
                ->url(\App\Filament\Resources\PartnershipResource::getUrl('index')),
        ];
    }
}
