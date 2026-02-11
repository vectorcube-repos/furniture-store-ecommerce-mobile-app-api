<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(64),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ])
                    ->required()
                    ->default(1),
                Select::make('categories')
                    ->relationship(
                        name: 'categories',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn ($query) => $query->where('status', 1)->orderBy('name'),
                    )
                    ->multiple()
                    ->searchable()
                    ->preload(),
                Select::make('colors')
                    ->relationship(
                        name: 'colors',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn ($query) => $query->where('status', 1)->orderBy('name'),
                    )
                    ->multiple()
                    ->searchable()
                    ->preload(),
                Select::make('materials')
                    ->relationship(
                        name: 'materials',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn ($query) => $query->where('status', 1)->orderBy('name'),
                    )
                    ->multiple()
                    ->searchable()
                    ->preload(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
