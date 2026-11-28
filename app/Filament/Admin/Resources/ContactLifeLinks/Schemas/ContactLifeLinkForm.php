<?php

namespace App\Filament\Admin\Resources\ContactLifeLinks\Schemas;

use App\Filament\Admin\Resources\ContactLifeLinks\ContactLifeLinkResource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactLifeLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('phone')
                ->tel()
                ->required()
                ->maxLength(20),

            TextInput::make('email')
                ->email()
                ->maxLength(255),

            Select::make('subject')
                ->label('Inquiry Type')
                ->options(ContactLifeLinkResource::SUBJECTS)
                ->required(),

            Textarea::make('message')
                ->required()
                ->rows(6)
                ->columnSpanFull(),
        ]);
    }
}
