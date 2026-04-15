<?php

namespace App\Filament\Resources\TourPackages\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TourPackageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Package Details')
                    ->schema([
                        TextEntry::make('title'),
                        TextEntry::make('slug'),
                        TextEntry::make('description'),
                        TextEntry::make('location'),

                        TextEntry::make('price')
                            ->prefix('₹ '),

                        TextEntry::make('duration_days')
                            ->label('Days'),

                        TextEntry::make('duration_nights')
                            ->label('Nights'),

                        TextEntry::make('max_travelers')
                            ->label('Max Travelers'),

                        TextEntry::make('status')
                            ->badge(),

                        IconEntry::make('featured')
                            ->boolean(),

                        ImageEntry::make('cover_image')
                            ->label('Cover Image'),

                        TextEntry::make('created_at')
                            ->dateTime('d M Y, h:i A'),

                        TextEntry::make('updated_at')
                            ->dateTime('d M Y, h:i A'),
                    ])
                    ->columns(2),
            ]);
    }
}