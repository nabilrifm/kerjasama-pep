<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnershipResource\Pages;
use App\Models\JenisPerjanjianMaster;
use App\Models\Partnership;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Tabs;

class PartnershipResource extends Resource
{
    protected static ?string $model = Partnership::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';
    protected static ?string $navigationGroup = null;
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Proses';
    protected static ?string $modelLabel = 'Kerja Sama';
    protected static ?string $pluralModelLabel = 'Kerja Sama';
    protected static ?string $slug = 'kerja-sama';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Tabs')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Informasi Kerja Sama')
                            ->schema([
                                Forms\Components\Grid::make(3)->schema([
                                    Forms\Components\Select::make('jenis_perjanjian_id')
                                        ->label('Jenis Perjanjian')
                                        ->relationship('jenisPerjanjianMaster', 'nama')
                                        ->required(),
                                    Forms\Components\TextInput::make('nama_kerja_sama')
                                        ->visible(fn ($record) => $record !== null && in_array($record->status, ['Proses Penandatanganan', 'Ditandatangani', 'Implementasi'])),
                                    Forms\Components\Select::make('jenis_kerja_sama_id')
                                        ->label('Jenis Kerja Sama')
                                        ->relationship('jenisKerjaSamaMaster', 'nama')
                                        ->visible(fn ($record) => $record !== null && in_array($record->status, ['Proses Penandatanganan', 'Ditandatangani', 'Implementasi'])),
                                ])->columnSpanFull(),
                                Forms\Components\Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('nomor_dokumen')
                                        ->label('Nomor Dokumen Internal')
                                        ->visible(fn ($record) => $record !== null && in_array($record->status, ['Ditandatangani', 'Implementasi'])),
                                    Forms\Components\TextInput::make('nomor_dokumen_mitra')
                                        ->label('Nomor Dokumen Mitra')
                                        ->visible(fn ($record) => $record !== null && in_array($record->status, ['Ditandatangani', 'Implementasi'])),
                                ])->columnSpanFull(),
                                Forms\Components\Select::make('mitra_id')
                                    ->relationship('mitra', 'nama_mitra')
                                    ->required()
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(fn ($state, $set) => $set('lokasi_mitra', \App\Models\Mitra::find($state)?->lokasi)),
                                Forms\Components\TextInput::make('lokasi_mitra')
                                    ->label('Lokasi Operasional')
                                    ->afterStateHydrated(fn ($component, $record) => $component->state($record?->mitra?->lokasi))
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->visible(fn ($record) => $record !== null && in_array($record->status, ['Ditandatangani', 'Implementasi'])),
                                Forms\Components\Grid::make(3)->schema([
                                    Forms\Components\DatePicker::make('tanggal_perjanjian')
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
                                                            $set('lama_pelaksanaan', ($tahun == (int)$tahun ? (int)$tahun : $tahun) . ' Tahun');
                                                        } else {
                                                            $set('lama_pelaksanaan', $bulan . ' Bulan');
                                                        }
                                                    } else {
                                                        $set('lama_pelaksanaan', null);
                                                    }
                                                } catch (\Exception $e) {
                                                    $set('lama_pelaksanaan', null);
                                                }
                                            }
                                        })
                                        ->visible(fn ($record) => $record !== null && in_array($record->status, ['Ditandatangani', 'Implementasi'])),
                                    Forms\Components\DatePicker::make('tanggal_berakhir')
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
                                                            $set('lama_pelaksanaan', ($tahun == (int)$tahun ? (int)$tahun : $tahun) . ' Tahun');
                                                        } else {
                                                            $set('lama_pelaksanaan', $bulan . ' Bulan');
                                                        }
                                                    } else {
                                                        $set('lama_pelaksanaan', null);
                                                    }
                                                } catch (\Exception $e) {
                                                    $set('lama_pelaksanaan', null);
                                                }
                                            }
                                        })
                                        ->visible(fn ($record) => $record !== null && in_array($record->status, ['Ditandatangani', 'Implementasi'])),
                                    Forms\Components\TextInput::make('lama_pelaksanaan')
                                        ->label('Lama Pelaksanaan')
                                        ->afterStateHydrated(fn ($component, $record) => $component->state($record?->lama_pelaksanaan))
                                        ->disabled()
                                        ->dehydrated(false)
                                        ->visible(fn ($record) => $record !== null && !empty($record->tanggal_perjanjian) && !empty($record->tanggal_berakhir) && in_array($record->status, ['Ditandatangani', 'Implementasi'])),
                                ])->columnSpanFull(),

                                Forms\Components\TextInput::make('jumlah_peserta')
                                    ->numeric()
                                    ->visible(fn ($record) => $record !== null && in_array($record->status, ['Ditandatangani', 'Implementasi'])),
                                Forms\Components\TextInput::make('penerimaan_hasil')
                                    ->numeric()
                                    ->label('Penerimaan Hasil Kerja Sama (Rp)')
                                    ->visible(fn ($record) => $record !== null && in_array($record->status, ['Ditandatangani', 'Implementasi'])),
                                Forms\Components\FileUpload::make('file_dokumen_final')
                                    ->label('Dokumen Final')
                                    ->directory('partnerships/final_docs')
                                    ->openable()
                                    ->downloadable()
                                    ->columnSpanFull()
                                    ->visible(fn ($record) => $record !== null && in_array($record->status, ['Ditandatangani', 'Implementasi'])),

                                
                                // Inisiasi status histories (only Create)
                                Forms\Components\DatePicker::make('tanggal')
                                    ->label('Tanggal')
                                    ->visible(fn ($record) => $record === null)
                                    ->required(fn ($record) => $record === null),
                                Forms\Components\Textarea::make('memo')
                                    ->label('Memo')
                                    ->visible(fn ($record) => $record === null),
                                Forms\Components\Textarea::make('tindak_lanjut')
                                    ->label('Tindak Lanjut')
                                    ->visible(fn ($record) => $record === null),
                                Forms\Components\FileUpload::make('dokumen_file_multiple')
                                    ->label('Dokumen Pendukung')
                                    ->directory('partnerships/status_docs')
                                    ->openable()
                                    ->downloadable()
                                    ->multiple()
                                    ->visible(fn ($record) => $record === null),
                                Forms\Components\Hidden::make('status')
                                    ->default('Proses Pembahasan'),
                            ])->columns(2),

                        Forms\Components\Tabs\Tab::make('Riwayat')
                            ->schema([
                                Forms\Components\ViewField::make('riwayat_status')
                                    ->view('filament.components.history-timeline')
                                    ->columnSpanFull()
                                    ->label(''),
                            ])
                            ->visible(fn ($record) => $record !== null),
                    ])
                    ->columnSpanFull()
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
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Proses Pembahasan' => 'warning',
                        'Proses Penandatanganan' => 'indigo',
                        'Ditandatangani' => 'info',
                        'Implementasi' => 'success',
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
            ->recordUrl(fn ($record): string => static::getUrl('view', ['record' => $record]));
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPartnerships::route('/'),
            'create' => Pages\CreatePartnership::route('/create'),
            'view' => Pages\ViewPartnership::route('/{record}'),
            'edit' => Pages\EditPartnership::route('/{record}/edit'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getProvinsiOptions(): array
    {
        return [
            'Aceh' => 'Aceh',
            'Sumatera Utara' => 'Sumatera Utara',
            'Sumatera Barat' => 'Sumatera Barat',
            'Riau' => 'Riau',
            'Kepulauan Riau' => 'Kepulauan Riau',
            'Jambi' => 'Jambi',
            'Bengkulu' => 'Bengkulu',
            'Sumatera Selatan' => 'Sumatera Selatan',
            'Kepulauan Bangka Belitung' => 'Kepulauan Bangka Belitung',
            'Lampung' => 'Lampung',
            'Banten' => 'Banten',
            'DKI Jakarta' => 'DKI Jakarta',
            'Jawa Barat' => 'Jawa Barat',
            'Jawa Tengah' => 'Jawa Tengah',
            'DI Yogyakarta' => 'DI Yogyakarta',
            'Jawa Timur' => 'Jawa Timur',
            'Bali' => 'Bali',
            'Nusa Tenggara Barat' => 'Nusa Tenggara Barat',
            'Nusa Tenggara Timur' => 'Nusa Tenggara Timur',
            'Kalimantan Barat' => 'Kalimantan Barat',
            'Kalimantan Tengah' => 'Kalimantan Tengah',
            'Kalimantan Selatan' => 'Kalimantan Selatan',
            'Kalimantan Timur' => 'Kalimantan Timur',
            'Kalimantan Utara' => 'Kalimantan Utara',
            'Sulawesi Barat' => 'Sulawesi Barat',
            'Sulawesi Selatan' => 'Sulawesi Selatan',
            'Sulawesi Tengah' => 'Sulawesi Tengah',
            'Sulawesi Tenggara' => 'Sulawesi Tenggara',
            'Gorontalo' => 'Gorontalo',
            'Sulawesi Utara' => 'Sulawesi Utara',
            'Maluku Utara' => 'Maluku Utara',
            'Maluku' => 'Maluku',
            'Papua Barat Daya' => 'Papua Barat Daya',
            'Papua Barat' => 'Papua Barat',
            'Papua Tengah' => 'Papua Tengah',
            'Papua Pegunungan' => 'Papua Pegunungan',
            'Papua' => 'Papua',
            'Papua Selatan' => 'Papua Selatan',
        ];
    }
}
