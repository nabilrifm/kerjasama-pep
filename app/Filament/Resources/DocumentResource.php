<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DocumentResource\Pages;
use App\Filament\Resources\DocumentResource\RelationManagers;
use App\Models\Partnership;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;

class DocumentResource extends Resource
{
    protected static ?string $model = Partnership::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Dokumen';
    protected static ?string $modelLabel = 'Dokumen';
    protected static ?string $pluralModelLabel = 'Dokumen';
    protected static ?string $slug = 'dokumen';
    
    public static function canCreate(): bool
    {
        return false;
    }
    
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereIn('status', ['Ditandatangani', 'Implementasi']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_dokumen')
                    ->label('Dokumen')
                    ->html()
                    ->formatStateUsing(function ($record, $state): string {
                        $perjanjian = e($record?->jenisPerjanjianMaster?->nama ?? '');
                        $badge = $perjanjian ? \Illuminate\Support\Facades\Blade::render('<x-filament::badge color="primary" class="w-max mb-1">' . $perjanjian . '</x-filament::badge>') : '';
                        $nomor = e($state ?: '-');
                        $nomorMitra = $record?->nomor_dokumen_mitra ? '<span class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">' . e($record->nomor_dokumen_mitra) . '</span>' : '';
                        return '<div class="flex flex-col py-0.5">' . $badge . '<span class="text-sm text-gray-950 dark:text-white">' . $nomor . '</span>' . $nomorMitra . '</div>';
                    })
                    ->searchable(query: function ($query, string $search) {
                        $query->where('nomor_dokumen', 'like', "%{$search}%")
                              ->orWhere('nomor_dokumen_mitra', 'like', "%{$search}%")
                              ->orWhereHas('jenisPerjanjianMaster', fn ($q) => $q->where('nama', 'like', "%{$search}%"));
                    }),
                Tables\Columns\TextColumn::make('mitra.nama_mitra')
                    ->label('Mitra')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('nama_kerja_sama')
                    ->label('Nama Kerja Sama')
                    ->html()
                    ->formatStateUsing(function ($record, $state): string {
                        $jenis = e($record?->jenisKerjaSamaMaster?->nama ?? '');
                        $badge = $jenis ? \Illuminate\Support\Facades\Blade::render('<x-filament::badge color="primary" class="w-max mb-1">' . $jenis . '</x-filament::badge>') : '';
                        return '<div class="flex flex-col py-0.5">' . $badge . '<span class="text-sm text-gray-950 dark:text-white whitespace-normal break-words">' . e($state ?? '—') . '</span></div>';
                    })
                    ->searchable(query: function ($query, string $search) {
                        $query->where('nama_kerja_sama', 'like', "%{$search}%")
                              ->orWhereHas('jenisKerjaSamaMaster', fn ($q) => $q->where('nama', 'like', "%{$search}%"));
                    })
                    ->wrap(),
                Tables\Columns\TextColumn::make('tanggal_perjanjian')
                    ->label('Tanggal Perjanjian')
                    ->sortable()
                    ->formatStateUsing(fn ($state): string => $state ? \Carbon\Carbon::parse($state)->locale('id')->translatedFormat('d F Y') : '—'),
                Tables\Columns\TextColumn::make('tanggal_berakhir')
                    ->label('Tanggal Berakhir Perjanjian')
                    ->sortable()
                    ->formatStateUsing(fn ($state): string => $state ? \Carbon\Carbon::parse($state)->locale('id')->translatedFormat('d F Y') : '—'),
                Tables\Columns\TextColumn::make('lama_pelaksanaan')
                    ->label('Lama Pelaksanaan')
                    ->getStateUsing(fn ($record): ?string => $record->lama_pelaksanaan ?? '—'),
                Tables\Columns\TextColumn::make('status_dokumen')
                    ->label('Status Dokumen')
                    ->badge()
                    ->getStateUsing(function ($record): string {
                        if (! $record->tanggal_berakhir) {
                            return 'Aktif';
                        }
                        $date = \Carbon\Carbon::parse($record->tanggal_berakhir)->startOfDay();
                        if ($date->lt(\Carbon\Carbon::today())) {
                            return 'Tidak Aktif';
                        }
                        if ($date->between(\Carbon\Carbon::today(), \Carbon\Carbon::today()->addDays(60))) {
                            return 'Segera Berakhir';
                        }
                        return 'Aktif';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Aktif' => 'success',
                        'Segera Berakhir' => 'warning',
                        'Tidak Aktif' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_perjanjian_id')
                    ->relationship('jenisPerjanjianMaster', 'nama')
                    ->label('Jenis Perjanjian')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('mitra_id')
                    ->relationship('mitra', 'nama_mitra')
                    ->label('Mitra')
                    ->searchable(),
                Tables\Filters\Filter::make('tahun_perjanjian')
                    ->form([
                        Forms\Components\Select::make('tahun')
                            ->label('Tahun Perjanjian')
                            ->multiple()
                            ->options(function () {
                                $dbYears = \App\Models\Partnership::query()
                                    ->whereNotNull('tanggal_perjanjian')
                                    ->select(\Illuminate\Support\Facades\DB::raw('YEAR(tanggal_perjanjian) as year'))
                                    ->distinct()
                                    ->pluck('year')
                                    ->toArray();

                                $defaultYears = range((int) date('Y'), 2020);
                                $allYears = array_unique(array_merge($dbYears, $defaultYears));
                                $allYears = array_filter($allYears, fn ($val) => (int) $val <= (int) date('Y'));
                                rsort($allYears);

                                return array_combine($allYears, $allYears);
                            }),
                    ])
                    ->query(function ($query, array $data) {
                        if (! empty($data['tahun'])) {
                            $query->where(function ($q) use ($data) {
                                foreach ($data['tahun'] as $year) {
                                    $q->orWhereYear('tanggal_perjanjian', $year);
                                }
                            });
                        }
                        return $query;
                    }),
                Tables\Filters\Filter::make('tahun_berakhir')
                    ->form([
                        Forms\Components\Select::make('tahun')
                            ->label('Tahun Berakhir Perjanjian')
                            ->multiple()
                            ->options(function () {
                                $dbYears = \App\Models\Partnership::query()
                                    ->whereNotNull('tanggal_berakhir')
                                    ->select(\Illuminate\Support\Facades\DB::raw('YEAR(tanggal_berakhir) as year'))
                                    ->distinct()
                                    ->pluck('year')
                                    ->toArray();

                                rsort($dbYears);
                                return array_combine($dbYears, $dbYears);
                            }),
                    ])
                    ->query(function ($query, array $data) {
                        if (! empty($data['tahun'])) {
                            $query->where(function ($q) use ($data) {
                                foreach ($data['tahun'] as $year) {
                                    $q->orWhereYear('tanggal_berakhir', $year);
                                }
                            });
                        }
                        return $query;
                    }),
            ], layout: \Filament\Tables\Enums\FiltersLayout::AboveContentCollapsible)
            ->filtersFormColumns(4)
            ->actions([
                Tables\Actions\Action::make('preview')
                    ->label('Preview Dokumen')
                    ->modalHeading(function (Partnership $record): string {
                        $nomor = $record->nomor_dokumen ?: ($record->nomor_dokumen_mitra ?: '-');
                        if ($record->nomor_dokumen && $record->nomor_dokumen_mitra && $record->nomor_dokumen !== $record->nomor_dokumen_mitra) {
                            $nomor = $record->nomor_dokumen . ' - ' . $record->nomor_dokumen_mitra;
                        }
                        return 'Preview Dokumen (' . $nomor . ') — ' . ($record->nama_kerja_sama ?: 'Tanpa Judul');
                    })
                    ->modalWidth('7xl')
                    ->modalContent(fn (Partnership $record) => view('filament.components.document-preview-modal', ['record' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->extraAttributes(['class' => 'hidden', 'style' => 'display: none;']),
                Tables\Actions\Action::make('download')
                    ->label('Unduh Dokumen')
                    ->tooltip('Unduh Dokumen')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->iconButton()
                    ->url(function (Partnership $record) {
                        $val = $record->file_dokumen_final;
                        if (!$val) return null;
                        
                        if (is_array($val) && count($val) > 0) {
                            $val = array_values($val)[0];
                        } elseif (is_string($val) && str_starts_with($val, '[') && str_ends_with($val, ']')) {
                            $decoded = json_decode($val, true);
                            if (is_array($decoded) && count($decoded) > 0) {
                                $val = array_values($decoded)[0];
                            }
                        }
                        
                        return asset('storage/' . ltrim((string) $val, '/'));
                    })
                    ->openUrlInNewTab()
                    ->visible(fn (Partnership $record) => filled($record->file_dokumen_final)),
            ])
            ->recordAction('preview')
            ->bulkActions([
                //
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDocuments::route('/'),
        ];
    }
}
