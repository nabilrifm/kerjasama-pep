<?php

namespace App\Filament\Resources\PartnershipResource\Pages;

use App\Filament\Resources\PartnershipResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListPartnerships extends ListRecords
{
    protected static string $resource = PartnershipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Inisiasi Kerja Sama'),
        ];
    }

    public function getTabs(): array
    {
        $counts = static::getResource()::getEloquentQuery()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'semua' => Tab::make('Semua'),
            'proses_pembahasan' => Tab::make('Proses Pembahasan')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'Proses Pembahasan'))
                ->badge($counts->get('Proses Pembahasan', 0))
                ->badgeColor('warning'),
            'proses_penandatanganan' => Tab::make('Proses Penandatanganan')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'Proses Penandatanganan'))
                ->badge($counts->get('Proses Penandatanganan', 0))
                ->badgeColor('indigo'),
            'ditandatangani' => Tab::make('Ditandatangani')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'Ditandatangani'))
                ->badge($counts->get('Ditandatangani', 0))
                ->badgeColor('info'),
            'implementasi' => Tab::make('Implementasi')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'Implementasi'))
                ->badge($counts->get('Implementasi', 0))
                ->badgeColor('success'),
        ];
    }
}
