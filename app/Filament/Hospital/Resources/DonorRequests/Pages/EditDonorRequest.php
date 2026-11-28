<?php

namespace App\Filament\Hospital\Resources\DonorRequests\Pages;

use App\Filament\Hospital\Resources\DonorRequests\DonorRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDonorRequest extends EditRecord
{
    protected static string $resource = DonorRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
