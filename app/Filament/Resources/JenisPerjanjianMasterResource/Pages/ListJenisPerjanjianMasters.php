<?php

namespace App\Filament\Resources\JenisPerjanjianMasterResource\Pages;

use App\Filament\Resources\JenisPerjanjianMasterResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJenisPerjanjianMasters extends ListRecords
{
    protected static string $resource = JenisPerjanjianMasterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
