<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\DocumentResource;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DocumentStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $total = DocumentResource::getEloquentQuery()->count();

        $activeCount = DocumentResource::getEloquentQuery()
            ->where(function ($query) {
                $query->whereNull('tanggal_berakhir')
                    ->orWhere('tanggal_berakhir', '>=', Carbon::today());
            })->count();

        $expiringCount = DocumentResource::getEloquentQuery()
            ->whereNotNull('tanggal_berakhir')
            ->whereBetween('tanggal_berakhir', [Carbon::today(), Carbon::today()->addDays(60)])
            ->count();

        $inactiveCount = DocumentResource::getEloquentQuery()
            ->whereNotNull('tanggal_berakhir')
            ->where('tanggal_berakhir', '<', Carbon::today())
            ->count();

        $getPercentage = fn (int $count): string => ($total > 0 ? str_replace('.', ',', (string) round(($count / $total) * 100, 1)) : '0') . '% dari total';

        return [
            Stat::make('Total Dokumen', $total)
                ->description('Keseluruhan dokumen')
                ->url(DocumentResource::getUrl('index', ['activeTab' => 'semua'])),
            Stat::make('Dokumen Aktif', $activeCount)
                ->description($getPercentage($activeCount))
                ->url(DocumentResource::getUrl('index', ['activeTab' => 'aktif'])),
            Stat::make('Segera Berakhir', $expiringCount)
                ->description($getPercentage($expiringCount))
                ->url(DocumentResource::getUrl('index', ['activeTab' => 'segera_berakhir'])),
            Stat::make('Dokumen Tidak Aktif', $inactiveCount)
                ->description($getPercentage($inactiveCount))
                ->url(DocumentResource::getUrl('index', ['activeTab' => 'tidak_aktif'])),
        ];
    }
}
