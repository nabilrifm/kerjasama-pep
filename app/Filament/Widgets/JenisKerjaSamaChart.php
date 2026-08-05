<?php

namespace App\Filament\Widgets;

use App\Models\Partnership;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class JenisKerjaSamaChart extends ChartWidget
{
    protected static ?int $sort = 6;
    // protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Jenis Kerja Sama';

    protected function getData(): array
    {
        $data = Partnership::join('master_jenis_kerja_sama', 'kerja_sama.jenis_kerja_sama_id', '=', 'master_jenis_kerja_sama.id')
            ->whereIn('kerja_sama.status', ['Ditandatangani', 'Implementasi'])
            ->where(function ($query) {
                $query->whereNull('kerja_sama.tanggal_berakhir')
                      ->orWhere('kerja_sama.tanggal_berakhir', '>=', \Carbon\Carbon::today());
            })
            ->select('master_jenis_kerja_sama.nama as jenis_kerja_sama', DB::raw('count(*) as count'))
            ->groupBy('master_jenis_kerja_sama.nama')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jenis Kerja Sama',
                    'data' => $data->pluck('count')->toArray(),
                    'backgroundColor' => ['#60a5fa', '#34d399', '#f87171', '#fbbf24', '#a855f7', '#ec4899', '#38bdf8', '#fb7185', '#818cf8', '#4ade80'],
                    'borderColor' => ['#3b82f6', '#10b981', '#ef4444', '#f59e0b', '#9333ea', '#db2777', '#0284c7', '#e11d48', '#6366f1', '#22c55e'],
                ],
            ],
            'labels' => $data->pluck('jenis_kerja_sama')->toArray(),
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
