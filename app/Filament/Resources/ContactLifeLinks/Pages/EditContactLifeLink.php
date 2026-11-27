<?php

namespace App\Filament\Resources\ContactLifeLinks\Pages;

use App\Filament\Resources\ContactLifeLinks\ContactLifeLinkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditContactLifeLink extends EditRecord
{
    protected static string $resource = ContactLifeLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
