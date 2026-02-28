<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('sub_title'),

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
            ]);
    }
}
