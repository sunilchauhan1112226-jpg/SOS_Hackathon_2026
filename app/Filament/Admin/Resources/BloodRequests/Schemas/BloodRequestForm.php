<?php

namespace App\Filament\Admin\Resources\BloodRequests\Schemas;

use App\Filament\Admin\Resources\BloodRequests\BloodRequestResource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BloodRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('patient_name')
                ->required()
                ->maxLength(255),

            Select::make('blood_group')
                ->options(BloodRequestResource::BLOOD_GROUPS)
                ->required(),

            TextInput::make('units')
                ->numeric()
                ->minValue(1)
                ->required(),

            TextInput::make('hospital')
                ->required()
                ->maxLength(255),

            TextInput::make('contact_phone')
                ->tel()
                ->required()
                ->maxLength(20),

            Select::make('urgency')
                ->options(BloodRequestResource::URGENCIES)
                ->required(),

            Select::make('status')
                ->options(BloodRequestResource::STATUSES)
                ->required(),

            Textarea::make('notes')
                ->rows(4)
                ->columnSpanFull(),
        ]);
    }
}
