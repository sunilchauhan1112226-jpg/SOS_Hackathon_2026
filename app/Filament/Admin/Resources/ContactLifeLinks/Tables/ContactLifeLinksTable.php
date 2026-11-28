<?php

namespace App\Filament\Admin\Resources\ContactLifeLinks\Tables;

use App\Filament\Admin\Resources\ContactLifeLinks\ContactLifeLinkResource;
use App\Models\ContactLifeLink;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactLifeLinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone')
                    ->searchable(),

                TextColumn::make('email')
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('subject')
                    ->label('Inquiry Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'request'  => 'Urgent Request',
                        'donate'   => 'Donor',
                        'campaign' => 'Campaign',
                        'other'    => 'General',
                        default    => $state,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'request'  => 'danger',
                        'donate'   => 'success',
                        'campaign' => 'warning',
                        default    => 'gray',
                    }),

                TextColumn::make('message')
                    ->limit(50)
                    ->tooltip(fn (ContactLifeLink $record) => $record->message),

                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('subject')
                    ->label('Inquiry Type')
                    ->options(ContactLifeLinkResource::SUBJECTS),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
