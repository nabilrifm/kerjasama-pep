<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EvaluationResource\Pages;
use App\Models\Evaluation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EvaluationResource extends Resource
{
    protected static ?string $model = Evaluation::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = null;
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Evaluasi';
    protected static ?string $modelLabel = 'Evaluasi';
    protected static ?string $pluralModelLabel = 'Evaluasi';
    protected static ?string $slug = 'evaluasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('tahun')
                    ->label('Tahun')
                    ->options(function (?Evaluation $record) {
                        $years = range((int) date('Y'), (int) date('Y') - 5);
                        if ($record && $record->tahun && !in_array((int) $record->tahun, $years)) {
                            $years[] = (int) $record->tahun;
                            rsort($years);
                        }
                        return array_combine($years, $years);
                    })
                    ->required(),
                Forms\Components\Select::make('periode')
                    ->label('Periode')
                    ->options([
                        'Triwulan I' => 'Triwulan I',
                        'Triwulan II' => 'Triwulan II',
                        'Triwulan III' => 'Triwulan III',
                        'Triwulan IV' => 'Triwulan IV',
                        'Semester I' => 'Semester I',
                        'Semester II' => 'Semester II',
                        'Tahunan' => 'Tahunan',
                    ])
                    ->required(),
                Forms\Components\Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('dokumen')
                    ->directory('evaluations')
                    ->label('Dokumen Evaluasi')
                    ->openable()
                    ->downloadable()
                    ->multiple()
                    ->columnSpanFull()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable(),
                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->sortable(),
                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi'),
                Tables\Columns\IconColumn::make('dokumen_link')
                    ->label('Dokumen')
                    ->state(fn ($record): bool => !empty($record->dokumen))
                    ->icon(fn ($state): ?string => $state ? 'heroicon-o-arrow-down-tray' : null)
                    ->color('primary')
                    ->url(function ($record) {
                        $val = $record->dokumen;
                        if (empty($val)) return null;
                        if (is_string($val) && str_starts_with($val, '[') && str_ends_with($val, ']')) {
                            $decoded = json_decode($val, true);
                            $val = is_array($decoded) && count($decoded) > 0 ? $decoded[0] : $val;
                        } elseif (is_array($val)) {
                            $val = reset($val);
                        }
                        return $val ? \Illuminate\Support\Facades\Storage::url($val) : null;
                    }, shouldOpenInNewTab: true)
                    ->tooltip(fn ($record): ?string => !empty($record->dokumen) ? 'Unduh Dokumen' : null)
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvaluations::route('/'),
            'create' => Pages\CreateEvaluation::route('/create'),
            'edit' => Pages\EditEvaluation::route('/{record}/edit'),
        ];
    }
}
