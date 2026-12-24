<?php

namespace App\Filament\Resources\JourneyPhotoResource\Pages;

use App\Filament\Resources\JourneyPhotoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJourneyPhoto extends EditRecord
{
    protected static string $resource = JourneyPhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
