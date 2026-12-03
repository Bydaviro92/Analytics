<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')->label('Pedido'),
                TextEntry::make('user.email')->label('Usuario'),
                TextEntry::make('status')
                    ->label('Estado del envío')
                    ->formatStateUsing(fn (string $state): string => \App\Models\Order::STATUSES[$state] ?? $state),
                TextEntry::make('total_cents')
                    ->label('Total')
                    ->formatStateUsing(fn (int $state): string => number_format($state / 100, 2, ',', '.').' €'),
                TextEntry::make('shipping_name')->label('Destinatario'),
                TextEntry::make('shipping_address')->label('Dirección'),
                TextEntry::make('shipping_city')->label('Ciudad'),
                TextEntry::make('shipping_postal_code')->label('Código postal'),
                TextEntry::make('created_at')->label('Fecha')->dateTime(),
            ]);
    }
}
