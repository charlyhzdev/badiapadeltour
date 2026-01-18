<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TournamentResource\Pages;
use App\Models\Tournament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TournamentResource extends Resource
{
    protected static ?string $model = Tournament::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationLabel = 'Torneos';

    public static function getLabel(): string
    {
        return 'Torneo';
    }

    public static function getPluralLabel(): string
    {
        return 'Torneos';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información General del Torneo')
                    ->description('Detalles básicos del torneo')
                    ->schema([
                        Forms\Components\TextInput::make('nombre')
                            ->label('Nombre del Torneo')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Copa BPT Verano 2026'),

                        Forms\Components\Textarea::make('descripcion')
                            ->label('Descripción')
                            ->required()
                            ->maxLength(1000)
                            ->rows(3)
                            ->placeholder('Describe los detalles, premios y características del torneo'),

                        Forms\Components\Select::make('complejo_id')
                            ->label('Complejo Deportivo')
                            ->relationship('complejo', 'nombre')
                            ->required(),

                        Forms\Components\Select::make('nivel')
                            ->label('Nivel')
                            ->options([
                                'Principiante' => 'Principiante',
                                'Intermedio' => 'Intermedio',
                                'Avanzado' => 'Avanzado',
                                'Profesional' => 'Profesional',
                            ])
                            ->required()
                            ->native(false),
                    ])->columns(2),

                Forms\Components\Section::make('Fechas y Duración')
                    ->description('Establecer cuándo se realiza el torneo')
                    ->schema([
                        Forms\Components\DatePicker::make('fecha_inicio')
                            ->label('Fecha de Inicio')
                            ->required()
                            ->displayFormat('d/m/Y'),

                        Forms\Components\DatePicker::make('fecha_fin')
                            ->label('Fecha de Finalización')
                            ->required()
                            ->displayFormat('d/m/Y'),
                    ])->columns(2),

                Forms\Components\Section::make('Participantes')
                    ->description('Configurar el número de participantes')
                    ->schema([
                        Forms\Components\TextInput::make('max_participantes')
                            ->label('Máximo de Participantes')
                            ->numeric()
                            ->required()
                            ->minValue(2)
                            ->maxValue(1000)
                            ->step(1),

                        Forms\Components\TextInput::make('participantes_actuales')
                            ->label('Participantes Inscritos')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->maxValue(1000)
                            ->step(1),
                    ])->columns(2),

                Forms\Components\Section::make('Estado')
                    ->description('Gestionar el estado del torneo')
                    ->schema([
                        Forms\Components\Select::make('estado')
                            ->label('Estado del Torneo')
                            ->options([
                                'Abierto' => 'Abierto',
                                'Cerrado' => 'Cerrado',
                                'Finalizado' => 'Finalizado',
                                'Cancelado' => 'Cancelado',
                            ])
                            ->required()
                            ->native(false)
                            ->default('Abierto'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nombre')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('complejo.nombre')
                    ->label('Complejo')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nivel')
                    ->label('Nivel')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Principiante' => 'success',
                        'Intermedio' => 'info',
                        'Avanzado' => 'warning',
                        'Profesional' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('estado')
                    ->label('Estado')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Abierto' => 'success',
                        'Cerrado' => 'warning',
                        'Finalizado' => 'danger',
                        'Cancelado' => 'gray',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('fecha_inicio')
                    ->label('Inicio')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('fecha_fin')
                    ->label('Fin')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('participantes_actuales')
                    ->label('Inscritos')
                    ->sortable()
                    ->formatStateUsing(fn (string $state, $record) => "{$state}/{$record->max_participantes}"),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('estado')
                    ->options([
                        'Abierto' => 'Abierto',
                        'Cerrado' => 'Cerrado',
                        'Finalizado' => 'Finalizado',
                        'Cancelado' => 'Cancelado',
                    ]),

                Tables\Filters\SelectFilter::make('nivel')
                    ->options([
                        'Principiante' => 'Principiante',
                        'Intermedio' => 'Intermedio',
                        'Avanzado' => 'Avanzado',
                        'Profesional' => 'Profesional',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('fecha_inicio', 'desc');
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
            'index' => Pages\ListTournaments::route('/'),
            'create' => Pages\CreateTournament::route('/create'),
            'edit' => Pages\EditTournament::route('/{record}/edit'),
        ];
    }
}
