<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Producto')->searchable()->sortable(),
                TextColumn::make('category.name')->label('Categoría'),
                TextColumn::make('price_cents')
                    ->label('Precio')
                    ->formatStateUsing(fn (int $state): string => number_format($state / 100, 2, ',', '.').' €')
                    ->sortable(),
                TextColumn::make('stock')->label('Stock')->sortable(),
                TextColumn::make('is_active')->label('Visible')->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Sí' : 'No')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
