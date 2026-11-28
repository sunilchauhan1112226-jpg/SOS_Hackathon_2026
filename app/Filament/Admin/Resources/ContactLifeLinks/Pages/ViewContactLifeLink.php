<?php

namespace App\Filament\Admin\Resources\ContactLifeLinks\Pages;

use App\Filament\Admin\Resources\ContactLifeLinks\ContactLifeLinkResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewContactLifeLink extends ViewRecord
{
    protected static string $resource = ContactLifeLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
