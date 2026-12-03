<?php

namespace App\Filament\Resources\ExceptionLogs\Pages;

use App\Filament\Resources\ExceptionLogs\ExceptionLogResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewExceptionLog extends ViewRecord
{
    protected static string $resource = ExceptionLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
