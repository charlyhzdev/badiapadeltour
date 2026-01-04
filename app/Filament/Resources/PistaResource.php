<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PistaResource\Pages;
use App\Filament\Resources\PistaResource\RelationManagers;
use App\Models\Pista;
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

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información de la Pista')
                    ->description('Detalles de la pista de pádel')
                    ->schema([
                        Forms\Components\Select::make('complejo_id')
                            ->label('Complejo')
                            ->relationship('complejo', 'nombre')
                            ->required(),

                        Forms\Components\TextInput::make('nombre')
                            ->label('Nombre de la Pista')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: Pista 1 - Interior'),

                        Forms\Components\Select::make('tipo')
                            ->label('Tipo')
                            ->options([
                                'indoor' => 'Indoor / Interior',
                                'outdoor' => 'Outdoor / Exterior',
                            ])
                            ->required(),

                        Forms\Components\Toggle::make('es_dobles')
                            ->label('Apta para Dobles')
                            ->default(true)
                            ->onColor('primary')
                            ->offColor('gray'),

                        Forms\Components\Textarea::make('descripcion')
                            ->label('Descripción')
                            ->rows(3)
                            ->placeholder('Descripción breve de la pista')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('precio_hora')
                            ->label('Precio por Hora (€)')
                            ->numeric()
                            ->required()
                            ->step(0.01)
                            ->placeholder('40.00'),

                        Forms\Components\Toggle::make('disponible')
                            ->label('Disponible para Reservar')
                            ->default(true)
                            ->onColor('primary')
                            ->offColor('gray'),

                        Forms\Components\FileUpload::make('imagen')
                            ->label('Imagen de la Pista')
                            ->image()
                            ->disk('public')
                            ->directory('Pistas')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->columnSpanFull(),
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
                    ])
                    ->sortable(),

                Tables\Columns\IconColumn::make('es_dobles')
                    ->label('Dobles')
                    ->boolean(),

                Tables\Columns\TextColumn::make('precio_hora')
                    ->label('Precio/h')
                    ->money('EUR')
                    ->sortable(),

                Tables\Columns\IconColumn::make('disponible')
                    ->label('Disponible')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\ImageColumn::make('imagen')
                    ->label('Imagen')
                    ->disk('public')
                    ->height(40)
                    ->width(40),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime()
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
                        'indoor' => 'Interior',
                        'outdoor' => 'Exterior',
                    ]),

                Tables\Filters\TernaryFilter::make('disponible')
                    ->label('Disponibilidad')
                    ->queries(
                        true: fn (Builder $query) => $query->where('disponible', true),
                        false: fn (Builder $query) => $query->where('disponible', false),
                    ),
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
            // Relación con reservas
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
