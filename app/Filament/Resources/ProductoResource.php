<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductoResource\Pages;
use App\Filament\Resources\ProductoResource\RelationManagers;
use App\Models\Tienda\Producto;
use App\Models\Tienda\Categoria;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductoResource extends Resource
{
    protected static ?string $model = Producto::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    
    protected static ?string $navigationGroup = 'Tienda';
    
    protected static ?string $modelLabel = 'Producto';
    
    protected static ?string $pluralModelLabel = 'Productos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información Básica')
                    ->schema([
                        Forms\Components\TextInput::make('nombre')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        
                        Forms\Components\Textarea::make('descripcion')
                            ->rows(4)
                            ->columnSpanFull(),
                        
                        Forms\Components\Select::make('categoria_id')
                            ->label('Categoría')
                            ->options(Categoria::pluck('nombre', 'id'))
                            ->required()
                            ->searchable(),
                        
                        Forms\Components\TextInput::make('precio')
                            ->required()
                            ->numeric()
                            ->prefix('€')
                            ->minValue(0)
                            ->step(0.01),
                        
                        Forms\Components\TextInput::make('stock')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Imágenes')
                    ->schema([
                        Forms\Components\FileUpload::make('imagen')
                            ->label('Imagen Principal')
                            ->image()
                            ->disk('public_assets')
                            ->directory(function ($get, $record) {
                                $productoId = $record?->id ?? 'temp';
                                return "productos/{$productoId}";
                            })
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
                            ->getUploadedFileNameForStorageUsing(function ($file, $get, $record) {
                                $nombre = $get('nombre');
                                if (!$nombre) {
                                    $nombre = 'Producto';
                                }
                                // Normalizar caracteres especiales y acentos
                                $nombreLimpio = iconv('UTF-8', 'ASCII//TRANSLIT', $nombre);
                                $nombreLimpio = preg_replace('/[^a-zA-Z0-9]/', '', $nombreLimpio);
                                $extension = $file->getClientOriginalExtension();
                                return "{$nombreLimpio}.{$extension}";
                            })
                            ->preserveFilenames()
                            ->imageEditor()
                            ->maxSize(5120),
                        
                        Forms\Components\FileUpload::make('imagenes')
                            ->label('Galería de Imágenes')
                            ->image()
                            ->multiple()
                            ->disk('public_assets')
                            ->directory(function ($get, $record) {
                                $productoId = $record?->id ?? 'temp';
                                return "productos/{$productoId}";
                            })
                            ->dehydrateStateUsing(function ($state) {
                                if (!$state) {
                                    return null;
                                }

                                $paths = [];
                                foreach ((array) $state as $item) {
                                    if (is_array($item)) {
                                        $first = array_values($item)[0] ?? null;
                                        if (is_array($first)) {
                                            $first = array_values($first)[0] ?? null;
                                        }
                                        $item = $first;
                                    }

                                    if (is_string($item) && $item !== '') {
                                        $paths[] = str_starts_with($item, 'assets/')
                                            ? $item
                                            : 'assets/' . ltrim($item, '/');
                                    }
                                }

                                return $paths ?: null;
                            })
                            ->getUploadedFileNameForStorageUsing(function ($file, $get, $record) {
                                $nombre = $get('nombre');
                                if (!$nombre) {
                                    $nombre = 'Producto';
                                }
                                // Normalizar caracteres especiales y acentos
                                $nombreLimpio = iconv('UTF-8', 'ASCII//TRANSLIT', $nombre);
                                $nombreLimpio = preg_replace('/[^a-zA-Z0-9]/', '', $nombreLimpio);
                                
                                // Obtener el número de imágenes existentes para el sufijo
                                $imagenesExistentes = $get('imagenes') ?? [];
                                $count = is_array($imagenesExistentes) ? count($imagenesExistentes) : 0;
                                $sufijo = $count > 0 ? ($count + 1) : '';
                                
                                $extension = $file->getClientOriginalExtension();
                                return "{$nombreLimpio}{$sufijo}.{$extension}";
                            })
                            ->preserveFilenames()
                            ->imageEditor()
                            ->maxSize(5120)
                            ->maxFiles(5)
                            ->reorderable()
                            ->columnSpanFull(),
                    ]),
                
                Forms\Components\Section::make('Características')
                    ->schema([
                        Forms\Components\Toggle::make('destacado')
                            ->label('Producto Destacado'),
                        
                        Forms\Components\Toggle::make('novedad')
                            ->label('Novedad'),
                        
                        Forms\Components\TextInput::make('orden')
                            ->numeric()
                            ->default(0)
                            ->helperText('Orden de visualización (menor número = mayor prioridad)'),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('imagen')
                    ->label('Imagen')
                    ->circular()
                    ->defaultImageUrl(url('/images/placeholder.png')),
                
                Tables\Columns\TextColumn::make('nombre')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                
                Tables\Columns\TextColumn::make('categoria.nombre')
                    ->label('Categoría')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('precio')
                    ->money('EUR')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('stock')
                    ->numeric()
                    ->sortable()
                    ->color(fn ($state) => $state > 10 ? 'success' : ($state > 0 ? 'warning' : 'danger')),
                
                Tables\Columns\IconColumn::make('destacado')
                    ->boolean()
                    ->label('Destacado'),
                
                Tables\Columns\IconColumn::make('novedad')
                    ->boolean()
                    ->label('Novedad'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('categoria')
                    ->relationship('categoria', 'nombre')
                    ->label('Categoría'),
                
                Tables\Filters\TernaryFilter::make('destacado')
                    ->label('Destacado'),
                
                Tables\Filters\TernaryFilter::make('novedad')
                    ->label('Novedad'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('orden', 'asc');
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
            'index' => Pages\ListProductos::route('/'),
            'create' => Pages\CreateProducto::route('/create'),
            'edit' => Pages\EditProducto::route('/{record}/edit'),
        ];
    }
}
