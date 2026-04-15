<?php

namespace App\Filament\Manager\Resources\TourPackages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TourPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn($set, ?string $state) => $set('slug', Str::slug($state))),

                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),

                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),

                TextInput::make('price')
                    ->required()
                    ->numeric(),

                TextInput::make('duration_days')
                    ->required()
                    ->numeric(),

                TextInput::make('duration_nights')
                    ->required()
                    ->numeric(),

                TextInput::make('location')
                    ->required(),

                FileUpload::make('cover_image')
                    ->image()
                    ->disk('public')
                    ->directory('tour-packages'),

                TextInput::make('max_travelers')
                    ->numeric()
                    ->default(null),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->default('draft')
                    ->required(),

                Toggle::make('featured')
                    ->default(false)
                    ->required(),
            ]);
    }
}
