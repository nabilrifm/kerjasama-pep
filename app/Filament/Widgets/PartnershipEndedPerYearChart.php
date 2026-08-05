<?php

namespace App\Filament\Widgets;

use App\Models\Partnership;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PartnershipEndedPerYearChart extends ChartWidget
{
    protected static ?string $heading = 'Kerja Sama Berakhir per Tahun';
    protected static ?int $sort = 4;

    protected function getData(): array
    {
        $data = Partnership::select(
            DB::raw('YEAR(tanggal_berakhir) as year'),
            DB::raw('count(*) as count')
        )
        ->whereNotNull('tanggal_berakhir')
        ->whereIn('status', ['Ditandatangani', 'Implementasi'])
        ->groupBy('year')
        ->orderBy('year', 'asc')
        ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Kerja Sama Berakhir',
                    'data' => $data->pluck('count')->toArray(),
                    'backgroundColor' => '#ff8c6b',
                    'borderColor' => '#ff683a'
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
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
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
