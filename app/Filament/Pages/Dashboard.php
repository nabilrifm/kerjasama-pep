<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DocumentStatsWidget;
use App\Filament\Widgets\JenisKerjaSamaChart;
use App\Filament\Widgets\JenisMitraChart;
use App\Filament\Widgets\JenisPerjanjianChart;
use App\Filament\Widgets\StatsOverviewWidget;

class Dashboard extends \Filament\Pages\Dashboard
{
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Dashboard';

    public function getWidgets(): array
    {
        return [
            DocumentStatsWidget::class,
            StatsOverviewWidget::class,
            \App\Filament\Widgets\PartnershipPerYearChart::class,
            \App\Filament\Widgets\PartnershipEndedPerYearChart::class,
            JenisPerjanjianChart::class,
            JenisKerjaSamaChart::class,
            JenisMitraChart::class,
            \App\Filament\Widgets\PartnershipRevenuePerYearChart::class,
        ];
    }
}
