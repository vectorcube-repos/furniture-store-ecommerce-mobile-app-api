<?php

namespace App\Filament\Resources\Colors\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ColorInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('color_code'),
                TextEntry::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn ($state) => $state == 1 ? 'Active' : 'Inactive')
                    ->color(fn ($state) => $state == 1 ? 'success' : 'danger')
                    ->badge(),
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
