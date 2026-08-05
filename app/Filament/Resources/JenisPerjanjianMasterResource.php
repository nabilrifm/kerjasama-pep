<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JenisPerjanjianMasterResource\Pages;
use App\Models\JenisPerjanjianMaster;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JenisPerjanjianMasterResource extends Resource
{
    protected static ?string $model = JenisPerjanjianMaster::class;

    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Master';
    protected static ?string $navigationLabel = 'Jenis Perjanjian';
    protected static ?string $modelLabel = 'Jenis Perjanjian';
    protected static ?string $pluralModelLabel = 'Jenis Perjanjian';
    protected static ?string $slug = 'master-jenis-perjanjian';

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
            'index' => Pages\ListJenisPerjanjianMasters::route('/'),
            'create' => Pages\CreateJenisPerjanjianMaster::route('/create'),
            'edit' => Pages\EditJenisPerjanjianMaster::route('/{record}/edit'),
        ];
    }
}
