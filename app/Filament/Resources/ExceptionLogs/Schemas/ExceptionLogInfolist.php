<?php

namespace App\Filament\Resources\ExceptionLogs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ExceptionLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('created_at')->label('Fecha')->dateTime(),
                TextEntry::make('exception_class')->label('Tipo'),
                TextEntry::make('message')->label('Mensaje'),
                TextEntry::make('file')->label('Archivo'),
                TextEntry::make('line')->label('Línea'),
                TextEntry::make('route')->label('Ruta'),
                TextEntry::make('method')->label('Método'),
                TextEntry::make('path')->label('Ruta solicitada'),
                TextEntry::make('user.email')->label('Usuario'),
            ]);
    }
}
