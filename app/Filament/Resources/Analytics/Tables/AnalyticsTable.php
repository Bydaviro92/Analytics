<?php

namespace App\Filament\Resources\Analytics\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AnalyticsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')
                    ->label('Evento')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.email')
                    ->label('Usuario')
                    ->searchable(),
                TextColumn::make('product.name')
                    ->label('Producto')
                    ->searchable(),
                TextColumn::make('order_id')
                    ->label('Pedido')
                    ->sortable(),
                TextColumn::make('properties')
                    ->label('Datos')
                    ->formatStateUsing(
                        fn (?array $state): string => json_encode($state, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '—',
                    )
                    ->limit(100),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
