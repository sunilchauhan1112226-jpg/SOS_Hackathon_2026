<?php

namespace App\Filament\Admin\Resources\ContactLifeLinks\Pages;

use App\Filament\Admin\Resources\ContactLifeLinks\ContactLifeLinkResource;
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
