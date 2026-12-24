<?php

namespace App\Filament\Resources\JourneyPhotoResource\Pages;

use App\Filament\Resources\JourneyPhotoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJourneyPhotos extends ListRecords
{
    protected static string $resource = JourneyPhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
