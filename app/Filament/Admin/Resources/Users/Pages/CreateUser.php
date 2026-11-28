<?php

namespace App\Filament\Admin\Resources\Users\Pages;

use App\Enums\UserRole;
use App\Filament\Admin\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    // Because you are currently using this for Hospitals:
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['role'] = UserRole::Hospital->value;
        return $data;
    }
}
