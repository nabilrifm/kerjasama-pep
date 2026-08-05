<?php

namespace App\Filament\Widgets;

use App\Models\Partnership;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class JenisMitraChart extends ChartWidget
{
    protected static ?int $sort = 7;
    protected static ?string $heading = 'Jenis Mitra';

    protected function getData(): array
    {
        $categories = [
            'Kementerian/Lembaga',
            'Pemerintah Daerah',
            'Badan Usaha',
            'Perguruan Tinggi',
            'Badan Usaha Internasional',
            'Organisasi Internasional',
            'Yayasan',
        ];

        $counts = array_fill_keys($categories, 0);

        $data = Partnership::join('mitra', 'kerja_sama.mitra_id', '=', 'mitra.id')
            ->select('mitra.jenis_mitra', DB::raw('count(*) as count'))
            ->whereNotNull('mitra.jenis_mitra')
            ->whereIn('kerja_sama.status', ['Ditandatangani', 'Implementasi'])
            ->where(function ($query) {
                $query->whereNull('kerja_sama.tanggal_berakhir')
                      ->orWhere('kerja_sama.tanggal_berakhir', '>=', \Carbon\Carbon::today());
            })
            ->groupBy('mitra.jenis_mitra')
            ->get();

        foreach ($data as $item) {
            $counts[$item->jenis_mitra] = $item->count;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jenis Mitra',
                    'data' => array_values($counts),
                    'backgroundColor' => ['#f87171', '#60a5fa', '#facc15', '#4ade80', '#a855f7', '#ec4899', '#38bdf8', '#fb7185', '#818cf8', '#34d399'],
                    'borderColor' => ['#ef4444', '#3b82f6', '#f59e0b', '#22c55e', '#9333ea', '#db2777', '#0284c7', '#e11d48', '#6366f1', '#10b981'],
                ],
            ],
            'labels' => array_keys($counts),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array | RawJs | null
    {
        return RawJs::make(<<<'JS'
        {
            plugins: {
                legend: {
                    display: false,
                },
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
                    right: 20,
                    bottom: 10,
                    left: 20,
                },
            },
        }
        JS);
    }
}
