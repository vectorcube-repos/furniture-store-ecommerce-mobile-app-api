<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CategoryInfolist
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
                TextEntry::make('created_at')
                    ->label('Created At')
                    ->since()
                    ->dateTime('F j, Y, g:i a')
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label('Last Updated')
                    ->since()
                    ->dateTime('F j, Y, g:i a')
                    ->placeholder('-'),
            ]);
    }
}
