<?php

namespace App\Filament\Resources\DocumentResource\Pages;

use App\Filament\Resources\DocumentResource;
use Carbon\Carbon;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListDocuments extends ListRecords
{
    protected static string $resource = DocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $expiringCount = static::getResource()::getEloquentQuery()
            ->whereNotNull('tanggal_berakhir')
            ->whereBetween('tanggal_berakhir', [Carbon::today(), Carbon::today()->addDays(60)])
            ->count();

        $inactiveCount = static::getResource()::getEloquentQuery()
            ->whereNotNull('tanggal_berakhir')
            ->where('tanggal_berakhir', '<', Carbon::today())
            ->count();

        return [
            'semua' => Tab::make('Semua'),
            'aktif' => Tab::make('Aktif')
                ->modifyQueryUsing(fn (Builder $query) => $query->where(function ($q) {
                    $q->whereNull('tanggal_berakhir')
                      ->orWhere('tanggal_berakhir', '>=', Carbon::today());
                })),
            'segera_berakhir' => Tab::make('Segera Berakhir')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('tanggal_berakhir')->whereBetween('tanggal_berakhir', [Carbon::today(), Carbon::today()->addDays(60)]))
                ->badge($expiringCount > 0 ? $expiringCount : null)
                ->badgeColor('warning'),
            'tidak_aktif' => Tab::make('Tidak Aktif')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('tanggal_berakhir')->where('tanggal_berakhir', '<', Carbon::today()))
                ->badge($inactiveCount > 0 ? $inactiveCount : null)
                ->badgeColor('danger'),
        ];
    }
}
