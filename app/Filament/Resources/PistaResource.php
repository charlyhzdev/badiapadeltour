<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PistaResource\Pages;
use App\Filament\Resources\PistaResource\RelationManagers;
use App\Models\Pista;
use App\Models\Complejo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PistaResource extends Resource
{
    protected static ?string $model = Pista::class;

    protected static ?string $navigationIcon = 'heroicon-o-square-3-stack-3d';

    protected static ?string $recordTitleAttribute = 'nombre';

    protected static ?string $navigationGroup = 'Gestión de Pistas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información de la Pista')
                    ->description('Datos básicos de la pista de pádel')
                    ->schema([
                        Forms\Components\Select::make('complejo_id')
                            ->label('Complejo')
                            ->options(Complejo::pluck('nombre', 'id'))
                            ->required()
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('nombre')
                            ->label('Nombre de la Pista')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: Pista 1'),

                        Forms\Components\Select::make('tipo')
                            ->label('Tipo de Pista')
                            ->required()
                            ->options([
                                'indoor' => 'Indoor (Cubierta)',
                                'outdoor' => 'Outdoor (Exterior)',
                            ])
                            ->default('outdoor'),

                        Forms\Components\Toggle::make('es_dobles')
                            ->label('¿Pista de Dobles?')
                            ->default(true)
                            ->helperText('Indica si la pista es para juego de dobles'),

                        Forms\Components\TextInput::make('precio_hora')
                            ->label('Precio por Hora')
                            ->required()
                            ->numeric()
                            ->prefix('€')
                            ->minValue(0)
                            ->step(0.01)
                            ->default(20.00),

                        Forms\Components\Toggle::make('disponible')
                            ->label('Pista Disponible')
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger')
                            ->helperText('Marca si la pista está disponible para reservas'),

                        Forms\Components\FileUpload::make('imagen')
                            ->label('Imagen de la Pista')
                            ->image()
                            ->disk('public_assets')
                            ->directory('pistas')
                            ->dehydrateStateUsing(function ($state) {
                                if (is_array($state)) {
                                    $first = array_values($state)[0] ?? null;
                                    if (is_array($first)) {
                                        $first = array_values($first)[0] ?? null;
                                    }
                                    $state = $first;
                                }

                                if (!is_string($state) || $state === '') {
                                    return null;
                                }

                                return str_starts_with($state, 'assets/')
                                    ? $state
                                    : 'assets/' . ltrim($state, '/');
                            })
                            ->getUploadedFileNameForStorageUsing(function ($file, $get) {
                                $complejoId = $get('complejo_id');
                                if ($complejoId) {
                                    $complejo = \App\Models\Complejo::find($complejoId);
                                    if ($complejo) {
                                        // Limpiar caracteres especiales y acentos
                                        $nombreComplejo = $complejo->nombre;
                                        $nombreComplejo = iconv('UTF-8', 'ASCII//TRANSLIT', $nombreComplejo);
                                        $nombreComplejo = preg_replace('/[^a-zA-Z0-9]/', '', $nombreComplejo);
                                        $nombreComplejo = strtolower($nombreComplejo);
                                    } else {
                                        $nombreComplejo = 'complejo';
                                    }
                                } else {
                                    $nombreComplejo = 'complejo';
                                }
                                
                                // Contar cuántas pistas ya tiene este complejo para el sufijo
                                $countPistas = \App\Models\Pista::where('complejo_id', $complejoId)->count();
                                $sufijo = $countPistas > 0 ? ($countPistas + 1) : '';
                                
                                $extension = $file->getClientOriginalExtension();
                                return "{$nombreComplejo}_pista{$sufijo}.{$extension}";
                            })
                            ->preserveFilenames()
                            ->imageEditor()
                            ->maxSize(5120)
                            ->columnSpanFull()
                            ->helperText('Imagen representativa de la pista. Se guardará como: (complejo)_pista.ext'),
                    ])->columns(2),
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

                Tables\Columns\BadgeColumn::make('tipo')
                    ->label('Tipo')
                    ->colors([
                        'primary' => 'indoor',
                        'success' => 'outdoor',
                    ]),

                Tables\Columns\IconColumn::make('es_dobles')
                    ->label('Dobles')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('precio_hora')
                    ->label('Precio/Hora')
                    ->money('EUR')
                    ->sortable(),

                Tables\Columns\IconColumn::make('disponible')
                    ->label('Disponible')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\ImageColumn::make('imagen')
                    ->label('Imagen')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-pista.jpg')),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creada')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('complejo_id')
                    ->label('Complejo')
                    ->relationship('complejo', 'nombre'),

                Tables\Filters\SelectFilter::make('tipo')
                    ->label('Tipo')
                    ->options([
                        'indoor' => 'Indoor',
                        'outdoor' => 'Outdoor',
                    ]),

                Tables\Filters\TernaryFilter::make('disponible')
                    ->label('Disponible')
                    ->placeholder('Todas las pistas')
                    ->trueLabel('Solo disponibles')
                    ->falseLabel('No disponibles'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListPistas::route('/'),
            'create' => Pages\CreatePista::route('/create'),
            'edit' => Pages\EditPista::route('/{record}/edit'),
        ];
    }
}
