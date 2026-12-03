<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Category;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nombre')->required()->maxLength(255),
                TextInput::make('slug')->label('URL')->required()->unique(ignoreRecord: true)->maxLength(255),
                Select::make('category_id')
                    ->label('Categoría')
                    ->options(Category::query()->where('is_active', true)->orderBy('name')->pluck('name', 'id'))
                    ->searchable()
                    ->nullable(),
                Textarea::make('description')->label('Descripción')->rows(4)->columnSpanFull(),
                TextInput::make('price_cents')
                    ->label('Precio (céntimos)')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->required(),
                TextInput::make('stock')->label('Stock')->numeric()->integer()->minValue(0)->required(),
                TextInput::make('image_url')->label('URL de imagen')->url()->maxLength(2048),
                Toggle::make('is_active')->label('Visible en tienda')->default(true),
            ]);
    }
}
