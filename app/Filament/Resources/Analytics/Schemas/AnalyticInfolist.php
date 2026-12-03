<?php

namespace App\Filament\Resources\Analytics\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AnalyticInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('key')->label('Evento'),
                TextEntry::make('user.email')->label('Usuario'),
                TextEntry::make('product.name')->label('Producto'),
                TextEntry::make('order_id')->label('Pedido'),
                TextEntry::make('visitor_id')->label('Visitante'),
                TextEntry::make('properties')
                    ->formatStateUsing(
                        fn (?array $state): string => json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '—',
                    ),
                TextEntry::make('created_at')->label('Fecha')->dateTime(),
            ]);
    }
}
