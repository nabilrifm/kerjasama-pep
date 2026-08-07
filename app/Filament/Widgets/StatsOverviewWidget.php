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
        $total = Partnership::count();

        $pembahasanCount = Partnership::where('status', 'Proses Pembahasan')->count();
        $penandatangananCount = Partnership::where('status', 'Proses Penandatanganan')->count();
        $ditandatanganiCount = Partnership::where('status', 'Ditandatangani')->count();
        $implementasiCount = Partnership::where('status', 'Implementasi')->count();

        $getPercentage = fn (int $count): string => ($total > 0 ? str_replace('.', ',', (string) round(($count / $total) * 100, 1)) : '0') . '% dari total';

        return [
            Stat::make('Proses Pembahasan', $pembahasanCount)
                ->description($getPercentage($pembahasanCount))
                ->url(\App\Filament\Resources\PartnershipResource::getUrl('index', ['activeTab' => 'proses_pembahasan'])),
            Stat::make('Proses Penandatanganan', $penandatangananCount)
                ->description($getPercentage($penandatangananCount))
                ->url(\App\Filament\Resources\PartnershipResource::getUrl('index', ['activeTab' => 'proses_penandatanganan'])),
            Stat::make('Ditandatangani', $ditandatanganiCount)
                ->description($getPercentage($ditandatanganiCount))
                ->url(\App\Filament\Resources\PartnershipResource::getUrl('index', ['activeTab' => 'ditandatangani'])),
            Stat::make('Implementasi', $implementasiCount)
                ->description($getPercentage($implementasiCount))
                ->url(\App\Filament\Resources\PartnershipResource::getUrl('index', ['activeTab' => 'implementasi'])),
        ];
    }
}
