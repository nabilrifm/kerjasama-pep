<?php

namespace App\Filament\Resources\JenisKerjaSamaMasterResource\Pages;

use App\Filament\Resources\JenisKerjaSamaMasterResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJenisKerjaSamaMasters extends ListRecords
{
    protected static string $resource = JenisKerjaSamaMasterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
