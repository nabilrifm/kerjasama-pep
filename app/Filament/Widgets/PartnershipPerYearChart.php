<?php

namespace App\Filament\Widgets;

use App\Models\Partnership;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PartnershipPerYearChart extends ChartWidget
{
    protected static ?string $heading = 'Jumlah Kerja Sama per Tahun';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = Partnership::select(
            DB::raw('YEAR(tanggal_perjanjian) as year'),
            DB::raw('count(*) as count')
        )
        ->whereNotNull('tanggal_perjanjian')
        ->whereIn('status', ['Ditandatangani', 'Implementasi'])
        ->groupBy('year')
        ->orderBy('year', 'asc')
        ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Kerja Sama',
                    'data' => $data->pluck('count')->toArray(),
                    'backgroundColor' => '#85c886',
                    'borderColor' => '#70be72',
                ],
            ],
            'labels' => $data->pluck('year')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'layout' => [
                'padding' => [
                    'top' => 35,
                    'right' => 20,
                    'bottom' => 10,
                    'left' => 20,
                ],
            ],
        ];
    }
}
