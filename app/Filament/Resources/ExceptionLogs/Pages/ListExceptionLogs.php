<?php

namespace App\Filament\Resources\ExceptionLogs\Pages;

use App\Filament\Resources\ExceptionLogs\ExceptionLogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExceptionLogs extends ListRecords
{
    protected static string $resource = ExceptionLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
