<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MitraResource\Pages;
use App\Filament\Resources\MitraResource\RelationManagers;
use App\Models\Mitra;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MitraResource extends Resource
{
    protected static ?string $model = Mitra::class;

    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Master';
    protected static ?string $navigationLabel = 'Mitra';
    protected static ?string $modelLabel = 'Mitra';
    protected static ?string $pluralModelLabel = 'Mitra';
    protected static ?string $slug = 'mitra';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_mitra')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('jenis_mitra')
                    ->options([
                        'Kementerian/Lembaga' => 'Kementerian/Lembaga',
                        'Pemerintah Daerah' => 'Pemerintah Daerah',
                        'Badan Usaha' => 'Badan Usaha',
                        'Perguruan Tinggi' => 'Perguruan Tinggi',
                        'Badan Usaha Internasional' => 'Badan Usaha Internasional',
                        'Organisasi Internasional' => 'Organisasi Internasional',
                        'Yayasan' => 'Yayasan',
                    ])
                    ->required(),
                Forms\Components\Select::make('lokasi')
                    ->label('Lokasi Operasional')
                    ->options(\App\Filament\Resources\PartnershipResource::getProvinsiOptions())
                    ->searchable()
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_mitra')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jenis_mitra')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('lokasi')
                    ->label('Lokasi Operasional')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListMitras::route('/'),
            'create' => Pages\CreateMitra::route('/create'),
            'edit' => Pages\EditMitra::route('/{record}/edit'),
        ];
    }
}
