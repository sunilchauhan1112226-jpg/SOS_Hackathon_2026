<?php

namespace App\Filament\Admin\Resources\BloodRequests\Tables;

use App\Filament\Admin\Resources\BloodRequests\BloodRequestResource;
use App\Models\BloodRequest;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BloodRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('blood_group')
                    ->label('Group')
                    ->badge()
                    ->color('danger')
                    ->placeholder('—')
                    ->sortable(),

                TextColumn::make('patient_name')
                    ->searchable()
                    ->sortable()
                    ->placeholder('—'),

                TextColumn::make('units')
                    ->formatStateUsing(fn ($state): string => filled($state) ? "{$state} Pint(s)" : '—')
                    ->sortable(),

                TextColumn::make('hospital')
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('contact_phone')
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('requester.name')
                    ->label('Receiver')
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('urgency')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => filled($state) ? (BloodRequestResource::URGENCIES[$state] ?? $state) : '—')
                    ->color(fn (?string $state): string => match ($state) {
                        'critical' => 'danger',
                        'urgent'   => 'warning',
                        default    => 'info',
                    }),

                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => filled($state) ? (BloodRequestResource::STATUSES[$state] ?? $state) : '—')
                    ->color(fn (?string $state): string => match ($state) {
                        'fulfilled' => 'success',
                        'cancelled' => 'gray',
                        default     => 'warning',
                    }),

                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('blood_group')
                    ->options(BloodRequestResource::BLOOD_GROUPS),

                SelectFilter::make('urgency')
                    ->options(BloodRequestResource::URGENCIES),

                SelectFilter::make('status')
                    ->options(BloodRequestResource::STATUSES),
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
