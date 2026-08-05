<?php

namespace App\Filament\Widgets;

use App\Models\Partnership;
use Filament\Widgets\ChartWidget;

class PartnershipRevenuePerYearChart extends ChartWidget
{
    protected static ?string $heading = 'Penerimaan Hasil Kerja Sama';
    protected static ?int $sort = 8;
    // protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $data = Partnership::select('tanggal_perjanjian', 'penerimaan_hasil')
            ->whereNotNull('tanggal_perjanjian')
            ->whereNotNull('penerimaan_hasil')
            ->where('penerimaan_hasil', '!=', '')
            ->whereIn('status', ['Ditandatangani', 'Implementasi'])
            ->get()
            ->groupBy(fn ($item) => \Carbon\Carbon::parse($item->tanggal_perjanjian)->format('Y'))
            ->map(function ($items) {
                return $items->sum(function ($item) {
                    return (float) preg_replace('/[^0-9.]/', '', (string) $item->penerimaan_hasil);
                });
            })
            ->sortKeys();

        $valuesInJuta = $data->map(fn ($val) => round($val / 1000000, 2))->values()->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Total Penerimaan',
                    'data' => $valuesInJuta,
                    'backgroundColor' => '#60a5fa',
                    'borderColor' => '#3b82f6',
                ],
            ],
            'labels' => $data->keys()->toArray(),
        ];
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
                    'right' => 50,
                    'bottom' => 10,
                    'left' => 20,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
