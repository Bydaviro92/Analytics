<?php

namespace App\Filament\Resources\ExceptionLogs;

use App\Filament\Resources\ExceptionLogs\Pages\ListExceptionLogs;
use App\Filament\Resources\ExceptionLogs\Pages\ViewExceptionLog;
use App\Filament\Resources\ExceptionLogs\Schemas\ExceptionLogInfolist;
use App\Filament\Resources\ExceptionLogs\Tables\ExceptionLogsTable;
use App\Models\ExceptionLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ExceptionLogResource extends Resource
{
    protected static ?string $model = ExceptionLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function infolist(Schema $schema): Schema
    {
        return ExceptionLogInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExceptionLogsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExceptionLogs::route('/'),
            'view' => ViewExceptionLog::route('/{record}'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return 'Errores';
    }

    public static function getModelLabel(): string
    {
        return 'error';
    }

    public static function getPluralModelLabel(): string
    {
        return 'errores';
    }
}
