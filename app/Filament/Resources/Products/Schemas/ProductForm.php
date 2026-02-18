<?php
namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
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
                        modifyQueryUsing: fn($query) => $query->where('status', 1)->orderBy('name'),
                    )
                    ->multiple()
                    ->searchable()
                    ->preload(),
                Select::make('colors')
                    ->relationship(
                        name: 'colors',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn($query) => $query->where('status', 1)->orderBy('name'),
                    )
                    ->multiple()
                    ->searchable()
                    ->preload(),
                Select::make('materials')
                    ->relationship(
                        name: 'materials',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn($query) => $query->where('status', 1)->orderBy('name'),
                    )
                    ->multiple()
                    ->searchable()
                    ->preload(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                SpatieMediaLibraryFileUpload::make('photo')
                    ->collection('photo')
                    ->conversion('thumbnail')
                    ->required()
                    ->maxSize(10240)
                    ->rules(['dimensions:min_width=600,min_height=400'])
                    ->validationMessages([
                        'dimensions' => 'The image must be at least 600px by 400px.',
                    ])
                    ->helperText('Upload an image with a minimum size of 600 × 400 pixels. Higher resolution images will be cropped to fit.')
                    ->image()
                    ->columnSpanFull()
                    ->imagePreviewHeight('300')
                    ->openable()
                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp']),
                Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
