<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

use App\Models\Partnership;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Proses Pembahasan', Partnership::where('status', 'Proses Pembahasan')->count())
                ->url(\App\Filament\Resources\PartnershipResource::getUrl('index', ['activeTab' => 'proses_pembahasan'])),
            Stat::make('Proses Penandatanganan', Partnership::where('status', 'Proses Penandatanganan')->count())
                ->url(\App\Filament\Resources\PartnershipResource::getUrl('index', ['activeTab' => 'proses_penandatanganan'])),
            Stat::make('Ditandatangani', Partnership::where('status', 'Ditandatangani')->count())
                ->url(\App\Filament\Resources\PartnershipResource::getUrl('index', ['activeTab' => 'ditandatangani'])),
            Stat::make('Implementasi', Partnership::where('status', 'Implementasi')->count())
                ->url(\App\Filament\Resources\PartnershipResource::getUrl('index', ['activeTab' => 'implementasi'])),
        ];
    }
}
