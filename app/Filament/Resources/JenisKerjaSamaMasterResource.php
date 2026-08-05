<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JenisKerjaSamaMasterResource\Pages;
use App\Models\JenisKerjaSamaMaster;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JenisKerjaSamaMasterResource extends Resource
{
    protected static ?string $model = JenisKerjaSamaMaster::class;

    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Master';
    protected static ?string $navigationLabel = 'Jenis Kerja Sama';
    protected static ?string $modelLabel = 'Jenis Kerja Sama';
    protected static ?string $pluralModelLabel = 'Jenis Kerja Sama';
    protected static ?string $slug = 'master-jenis-kerja-sama';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJenisKerjaSamaMasters::route('/'),
            'create' => Pages\CreateJenisKerjaSamaMaster::route('/create'),
            'edit' => Pages\EditJenisKerjaSamaMaster::route('/{record}/edit'),
        ];
    }
}
