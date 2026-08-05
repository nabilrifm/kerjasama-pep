<?php

namespace App\Filament\Resources\PartnershipActivityResource\Pages;

use App\Filament\Resources\PartnershipActivityResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPartnershipActivities extends ListRecords
{
    protected static string $resource = PartnershipActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
