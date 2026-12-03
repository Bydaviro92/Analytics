<?php

namespace App\Filament\Resources\ExceptionLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExceptionLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Fecha')->dateTime()->sortable(),
                TextColumn::make('exception_class')->label('Tipo')->searchable(),
                TextColumn::make('message')->label('Mensaje')->limit(100)->searchable(),
                TextColumn::make('route')->label('Ruta')->searchable(),
                TextColumn::make('method')->label('Método'),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
