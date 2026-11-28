<?php

namespace App\Filament\Hospital\Resources\DonorRequests\Pages;

use App\Filament\Hospital\Resources\DonorRequests\DonorRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDonorRequests extends ListRecords
{
    protected static string $resource = DonorRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
