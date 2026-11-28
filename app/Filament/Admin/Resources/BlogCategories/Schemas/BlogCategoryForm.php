<?php

namespace App\Filament\Admin\Resources\BlogCategories\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BlogCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Category details')
                    ->description('Set a clear name and URL-friendly slug for this category.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Category name')
                            ->placeholder('e.g. Tutorials')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('URL slug')
                            ->placeholder('e.g. tutorials')
                            ->helperText('Used in the category URL. Use lowercase letters, numbers, and hyphens.')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(2),
            ]);
    }
}
