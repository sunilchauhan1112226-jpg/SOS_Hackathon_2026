<?php

namespace App\Filament\Admin\Resources\Blogs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Blog post')
                    ->description('Create and organize your article.')
                    ->icon('heroicon-o-document-text')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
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
                            ->editOptionForm([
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
                            ->required(),
                        TextInput::make('title')
                            ->placeholder('Give your post a clear, engaging title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('URL slug')
                            ->placeholder('your-post-url')
                            ->helperText('Use lowercase letters, numbers, and hyphens.')
                            ->required()
                            ->maxLength(255),
                        FileUpload::make('image')
                            ->label('Featured image')
                            ->disk('public')
                            ->visibility('public')
                            ->image()
                            ->imageEditor()
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Article content')
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
