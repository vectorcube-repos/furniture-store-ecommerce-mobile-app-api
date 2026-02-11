<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn ($state) => $state == 1 ? 'Active' : 'Inactive')
                    ->color(fn ($state) => $state == 1 ? 'success' : 'danger')
                    ->badge(),
                TextEntry::make('categories')
                    ->label('Categories')
                    ->formatStateUsing(fn ($state) => $state?->pluck('name')->join(', ') ?? '-'),
                TextEntry::make('colors')
                    ->label('Colors')
                    ->formatStateUsing(fn ($state) => $state?->pluck('name')->join(', ') ?? '-'),
                TextEntry::make('materials')
                    ->label('Materials')
                    ->formatStateUsing(fn ($state) => $state?->pluck('name')->join(', ') ?? '-'),
                TextEntry::make('price')
                    ->money(),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->label('Created')
                    ->dateTime('M d, Y - h:i A')
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label('Updated')
                    ->dateTime('M d, Y - h:i A')
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->label('Deleted')
                    ->dateTime('M d, Y - h:i A')
                    ->placeholder('-')
                    ->hidden(fn ($state) => $state === null),
            ]);
    }
}
