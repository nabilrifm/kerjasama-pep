<?php

namespace App\Filament\Resources\PartnershipResource\Pages;

use App\Filament\Resources\PartnershipResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePartnership extends CreateRecord
{
    protected static string $resource = PartnershipResource::class;
    protected static ?string $title = 'Inisiasi Kerja Sama';

    protected $initialStatusData = null;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // keep initial status-related inputs to create status history after record is created
        $this->initialStatusData = [
            'tanggal' => $data['tanggal'] ?? null,
            'memo' => $data['memo'] ?? null,
            'tindak_lanjut' => $data['tindak_lanjut'] ?? null,
            'dokumen_file' => $data['dokumen_file_multiple'] ?? null,
        ];

        // remove those keys so they are not attempted to be saved on Partnership model
        unset($data['tanggal'], $data['memo'], $data['tindak_lanjut'], $data['dokumen_file_multiple']);

        return $data;
    }

    protected function afterCreate(): void
    {
        if ($this->record && $this->initialStatusData) {
            $this->record->statusHistories()->create([
                'status_lama' => null,
                'status_baru' => $this->record->status,
                'tanggal' => $this->initialStatusData['tanggal'] ?? now(),
                'memo' => $this->initialStatusData['memo'] ?? null,
                'tindak_lanjut' => $this->initialStatusData['tindak_lanjut'] ?? null,
                'dokumen_file' => $this->initialStatusData['dokumen_file'] ?? null,
            ]);
        }
    }
}
