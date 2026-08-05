<?php

namespace App\Filament\Widgets;

use App\Models\Partnership;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class JenisPerjanjianChart extends ChartWidget
{
    protected static ?int $sort = 5;
    protected static ?string $heading = 'Jenis Perjanjian';

    protected function getData(): array
    {
        $data = Partnership::join('master_jenis_perjanjian', 'kerja_sama.jenis_perjanjian_id', '=', 'master_jenis_perjanjian.id')
            ->whereIn('kerja_sama.status', ['Ditandatangani', 'Implementasi'])
            ->where(function ($query) {
                $query->whereNull('kerja_sama.tanggal_berakhir')
                      ->orWhere('kerja_sama.tanggal_berakhir', '>=', \Carbon\Carbon::today());
            })
            ->select('master_jenis_perjanjian.nama as jenis_perjanjian', DB::raw('count(*) as count'))
            ->groupBy('master_jenis_perjanjian.nama')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jenis Perjanjian',
                    'data' => $data->pluck('count')->toArray(),
                    'backgroundColor' => ['#f87171', '#60a5fa', '#facc15', '#4ade80'],
                ],
            ],
            'labels' => $data->pluck('jenis_perjanjian')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getOptions(): array | RawJs | null
    {
        return RawJs::make(<<<'JS'
        {
            plugins: {
                tooltip: {
                    callbacks: {
                        label: (context) => {
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += context.formattedValue;
                            return label;
                        },
                    },
                },
            },
            layout: {
                padding: {
                    top: 35,
                    right: 60,
                    bottom: 35,
                    left: 60,
                },
            },
            scales: {
                x: {
                    display: false,
                },
                y: {
                    display: false,
                },
            },
        }
        JS);
    }
}
