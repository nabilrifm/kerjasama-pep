<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnershipActivityResource\Pages;
use App\Models\PartnershipActivity;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PartnershipActivityResource extends Resource
{
    protected static ?string $model = PartnershipActivity::class;
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Proses';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Implementasi';
    protected static ?string $modelLabel = 'Implementasi';
    protected static ?string $pluralModelLabel = 'Implementasi';
    protected static ?string $slug = 'implementasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Kegiatan')
                    ->schema([
                        Forms\Components\Select::make('partnership_id')
                            ->relationship(
                                'partnership',
                                'nomor_dokumen',
                                modifyQueryUsing: fn ($query) => $query->whereIn('status', ['Ditandatangani', 'Implementasi']),
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record) => ($record->nomor_dokumen ?? '(Tanpa Nomor)') . ' - ' . ($record->nama_kerja_sama ?? '(Tanpa Nama Kerja Sama)'))
                            ->searchable()
                            ->preload()
                            ->label('Nomor Dokumen Kerja Sama'),
                        Forms\Components\TextInput::make('nama_kegiatan')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('tanggal_kegiatan')
                            ->required(),
                        Forms\Components\Textarea::make('deskripsi')
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('dokumen')
                            ->label('Dokumen Pendukung')
                            ->directory('partnership_activities')
                            ->openable()
                            ->downloadable()
                            ->multiple()
                            ->columnSpanFull(),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_kegiatan')->searchable(),
                Tables\Columns\TextColumn::make('partnership.nomor_dokumen')->label('Nomor Dokumen Kerja Sama')->searchable(),
                Tables\Columns\TextColumn::make('tanggal_kegiatan')->date(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPartnershipActivities::route('/'),
            'create' => Pages\CreatePartnershipActivity::route('/create'),
            'edit' => Pages\EditPartnershipActivity::route('/{record}/edit'),
        ];
    }
}
