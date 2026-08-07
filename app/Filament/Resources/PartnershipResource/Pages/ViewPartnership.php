<?php

namespace App\Filament\Resources\PartnershipResource\Pages;

use App\Filament\Resources\PartnershipResource;
use App\Models\Partnership;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Pages\ViewRecord;

class ViewPartnership extends ViewRecord
{
    protected static string $resource = PartnershipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('lanjut_pembahasan')
                ->label('Hasil Pembahasan')
                ->modalHeading('Hasil Pembahasan')
                ->modalWidth('4xl')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('warning')
                ->visible(fn (?Partnership $record): bool => $record && $record->status === 'Proses Pembahasan')
                ->form([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\DatePicker::make('tanggal')->label('Tanggal Pembahasan')->default(now())->required(),
                        Forms\Components\TextInput::make('nama_kerja_sama')->required(),
                        Forms\Components\Select::make('jenis_kerja_sama_id')
                            ->label('Jenis Kerja Sama')
                            ->options(fn () => \App\Models\JenisKerjaSamaMaster::pluck('nama', 'id')->toArray())
                            ->required(),
                        Forms\Components\Textarea::make('memo')->columnSpanFull(),
                        Forms\Components\Textarea::make('tindak_lanjut')->columnSpanFull(),
                        Forms\Components\FileUpload::make('dokumen_file')
                            ->label('Dokumen Pendukung')
                            ->directory('partnerships/status_docs')
                            ->multiple()
                            ->columnSpanFull(),
                    ]),
                ])
                ->action(function (Partnership $record, array $data) {
                    $record->update([
                        'nama_kerja_sama' => $data['nama_kerja_sama'],
                        'jenis_kerja_sama_id' => $data['jenis_kerja_sama_id'],
                        'status' => 'Proses Penandatanganan',
                    ]);
                    $record->statusHistories()->create([
                        'status_lama' => 'Proses Pembahasan',
                        'status_baru' => 'Proses Penandatanganan',
                        'tanggal' => $data['tanggal'],
                        'memo' => $data['memo'],
                        'tindak_lanjut' => $data['tindak_lanjut'],
                        'dokumen_file' => $data['dokumen_file'],
                    ]);
                    redirect(static::getResource()::getUrl('view', ['record' => $record]));
                }),
            Actions\Action::make('perbaikan_draft_penandatanganan')
                ->label(fn (?Partnership $record): string => ($record && $record->statusHistories()->where('status_baru', 'like', '%Draft%')->exists()) ? 'Perbaikan Draft' : 'Input Draft Kerja Sama')
                ->modalHeading(fn (?Partnership $record): string => ($record && $record->statusHistories()->where('status_baru', 'like', '%Draft%')->exists()) ? 'Perbaikan Draft' : 'Input Draft Kerja Sama')
                ->modalWidth('4xl')
                ->icon(fn (?Partnership $record): string => ($record && $record->statusHistories()->where('status_baru', 'like', '%Draft%')->exists()) ? 'heroicon-o-document-duplicate' : 'heroicon-o-document-plus')
                ->color('warning')
                ->visible(fn (?Partnership $record): bool => $record && $record->status === 'Proses Penandatanganan')
                ->form([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\DatePicker::make('tanggal')->label('Tanggal Input Draft')->default(now())->required(),
                        Forms\Components\Textarea::make('memo')->columnSpanFull(),
                        Forms\Components\Textarea::make('tindak_lanjut')->columnSpanFull(),
                        Forms\Components\FileUpload::make('dokumen_file')
                            ->label('Dokumen Draft')
                            ->directory('partnerships/draft_docs')
                            ->multiple()
                            ->required()
                            ->columnSpanFull(),
                    ]),
                ])
                ->action(function (Partnership $record, array $data) {
                    $draftCount = $record->statusHistories()
                        ->where('status_baru', 'like', '%Draft%')
                        ->count();
                    $statusName = ($draftCount === 0) ? 'Draft Awal' : 'Draft Revisi ' . $draftCount;
                    $record->statusHistories()->create([
                        'status_lama' => 'Proses Penandatanganan',
                        'status_baru' => $statusName,
                        'tanggal' => $data['tanggal'],
                        'memo' => $data['memo'],
                        'tindak_lanjut' => $data['tindak_lanjut'],
                        'dokumen_file' => $data['dokumen_file'],
                    ]);
                    redirect(static::getResource()::getUrl('view', ['record' => $record]));
                }),
            Actions\Action::make('lanjut_penandatanganan')
                ->label('Hasil Penandatanganan')
                ->modalHeading('Hasil Penandatanganan')
                ->modalWidth('4xl')
                ->icon('heroicon-o-document-check')
                ->color('info')
                ->visible(fn (?Partnership $record): bool => $record && $record->status === 'Proses Penandatanganan' && $record->statusHistories()->where('status_baru', 'like', '%Draft%')->exists())
                ->form([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\DatePicker::make('tanggal')->label('Tanggal Ditandatangani')->default(now())->required(),
                        Forms\Components\FileUpload::make('file_dokumen_final')
                            ->label('Dokumen Final')
                            ->directory('partnerships/final_docs')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('nomor_dokumen')->label('Nomor Dokumen Internal')->required(),
                        Forms\Components\TextInput::make('nomor_dokumen_mitra')->label('Nomor Dokumen Mitra'),
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\DatePicker::make('tanggal_perjanjian')
                                ->required()
                                ->label('Tanggal Perjanjian')
                                ->live(onBlur: true)
                                ->afterStateUpdated(function ($state, $get, $set) {
                                    $start = $state;
                                    $end = $get('tanggal_berakhir');
                                    if ($start && $end) {
                                        try {
                                            $startDate = \Carbon\Carbon::parse($start);
                                            $endDate = \Carbon\Carbon::parse($end);
                                            if ($startDate->year >= 1900 && $endDate->year >= 1900 && $startDate->lte($endDate)) {
                                                $bulan = (int) $startDate->diffInMonths($endDate);
                                                if ($bulan >= 12) {
                                                    $tahun = round($bulan / 12, 1);
                                                    $set('lama_pelaksanaan_preview', ($tahun == (int)$tahun ? (int)$tahun : $tahun) . ' Tahun');
                                                } else {
                                                    $set('lama_pelaksanaan_preview', $bulan . ' Bulan');
                                                }
                                            } else {
                                                $set('lama_pelaksanaan_preview', null);
                                            }
                                        } catch (\Exception $e) {
                                            $set('lama_pelaksanaan_preview', null);
                                        }
                                    }
                                }),
                            Forms\Components\DatePicker::make('tanggal_berakhir')
                                ->required()
                                ->label('Tanggal Berakhir')
                                ->afterOrEqual('tanggal_perjanjian')
                                ->minDate(fn ($get) => $get('tanggal_perjanjian'))
                                ->live(onBlur: true)
                                ->helperText(function ($get) {
                                    $start = $get('tanggal_perjanjian');
                                    $end = $get('tanggal_berakhir');
                                    if ($start && $end) {
                                        try {
                                            $startDate = \Carbon\Carbon::parse($start);
                                            $endDate = \Carbon\Carbon::parse($end);
                                            if ($startDate->year >= 1900 && $endDate->year >= 1900 && $startDate->gt($endDate)) {
                                                return new \Illuminate\Support\HtmlString('<span class="text-rose-600 dark:text-rose-400 font-medium text-xs" style="color: #e11d48;">Tanggal berakhir tidak boleh lebih awal dari tanggal perjanjian.</span>');
                                            }
                                        } catch (\Exception $e) { }
                                    }
                                    return null;
                                })
                                ->afterStateUpdated(function ($state, $get, $set) {
                                    $start = $get('tanggal_perjanjian');
                                    $end = $state;
                                    if ($start && $end) {
                                        try {
                                            $startDate = \Carbon\Carbon::parse($start);
                                            $endDate = \Carbon\Carbon::parse($end);
                                            if ($startDate->year >= 1900 && $endDate->year >= 1900 && $startDate->lte($endDate)) {
                                                $bulan = (int) $startDate->diffInMonths($endDate);
                                                if ($bulan >= 12) {
                                                    $tahun = round($bulan / 12, 1);
                                                    $set('lama_pelaksanaan_preview', ($tahun == (int)$tahun ? (int)$tahun : $tahun) . ' Tahun');
                                                } else {
                                                    $set('lama_pelaksanaan_preview', $bulan . ' Bulan');
                                                }
                                            } else {
                                                $set('lama_pelaksanaan_preview', null);
                                            }
                                        } catch (\Exception $e) {
                                            $set('lama_pelaksanaan_preview', null);
                                        }
                                    }
                                }),
                            Forms\Components\TextInput::make('lama_pelaksanaan_preview')
                                ->label('Lama Pelaksanaan')
                                ->disabled()
                                ->dehydrated(false),
                        ])->columnSpanFull(),
                        Forms\Components\TextInput::make('jumlah_peserta')->numeric(),
                        Forms\Components\TextInput::make('penerimaan_hasil')->numeric()->label('Penerimaan Hasil Kerja Sama (Rp)'),
                        Forms\Components\Textarea::make('memo')->columnSpanFull(),
                        Forms\Components\Textarea::make('tindak_lanjut')->columnSpanFull(),
                        Forms\Components\FileUpload::make('dokumen_file')
                            ->label('Dokumen Pendukung')
                            ->directory('partnerships/status_docs')
                            ->multiple()
                            ->columnSpanFull(),
                    ]),
                ])
                ->action(function (Partnership $record, array $data) {
                    $newStatus = $record->activities()->count() > 0 ? 'Implementasi' : 'Ditandatangani';
                    $record->update([
                        'file_dokumen_final' => $data['file_dokumen_final'],
                        'nomor_dokumen' => $data['nomor_dokumen'],
                        'nomor_dokumen_mitra' => $data['nomor_dokumen_mitra'],
                        'tanggal_perjanjian' => $data['tanggal_perjanjian'],
                        'tanggal_berakhir' => $data['tanggal_berakhir'],
                        'jumlah_peserta' => $data['jumlah_peserta'] ?? null,
                        'penerimaan_hasil' => $data['penerimaan_hasil'] ?? null,
                        'status' => $newStatus,
                    ]);
                    $record->statusHistories()->create([
                        'status_lama' => 'Proses Penandatanganan',
                        'status_baru' => $newStatus,
                        'tanggal' => $data['tanggal'],
                        'memo' => $data['memo'],
                        'tindak_lanjut' => $data['tindak_lanjut'],
                        'dokumen_file' => $data['dokumen_file'],
                    ]);
                    redirect(static::getResource()::getUrl('view', ['record' => $record]));
                }),
            Actions\Action::make('tambah_implementasi')
                ->label('Implementasi')
                ->icon('heroicon-o-play-circle')
                ->color('info')
                ->visible(fn (?Partnership $record): bool => $record && in_array($record->status, ['Ditandatangani', 'Implementasi']))
                ->modalHeading('Tambah Kegiatan Implementasi')
                ->modalWidth('4xl')
                ->form([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('nama_kegiatan')
                            ->label('Nama Kegiatan')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('tanggal_kegiatan')
                            ->label('Tanggal Kegiatan')
                            ->default(now())
                            ->required(),
                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('dokumen')
                            ->label('Dokumen Pendukung')
                            ->directory('partnership_activities')
                            ->multiple()
                            ->columnSpanFull(),
                    ]),
                ])
                ->action(function (Partnership $record, array $data) {
                    \App\Models\PartnershipActivity::create([
                        'partnership_id' => $record->id,
                        'nama_kegiatan' => $data['nama_kegiatan'],
                        'tanggal_kegiatan' => $data['tanggal_kegiatan'],
                        'deskripsi' => $data['deskripsi'] ?? null,
                        'dokumen' => $data['dokumen'] ?? null,
                    ]);
                    
                    \Filament\Notifications\Notification::make()
                        ->title('Kegiatan Implementasi Berhasil Ditambahkan')
                        ->success()
                        ->send();

                    redirect(static::getResource()::getUrl('view', ['record' => $record]));
                }),
            Actions\ActionGroup::make([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
                ->label('Lainnya')
                ->icon('heroicon-m-chevron-down')
                ->iconPosition('after')
                ->button(),
            Actions\Action::make('kembali')
                ->label('Kembali')
                ->color('gray')
                ->url(static::getResource()::getUrl('index')),
        ];
    }
}
