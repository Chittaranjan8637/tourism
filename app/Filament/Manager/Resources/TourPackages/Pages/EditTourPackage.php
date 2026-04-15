<?php

namespace App\Filament\Manager\Resources\TourPackages\Pages;

use App\Filament\Manager\Resources\TourPackages\TourPackageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTourPackage extends EditRecord
{
    protected static string $resource = TourPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
