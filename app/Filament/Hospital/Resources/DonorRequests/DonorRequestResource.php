<?php

namespace App\Filament\Hospital\Resources\DonorRequests;

use App\Filament\Hospital\Resources\DonorRequests\Pages\ListDonorRequests;
use App\Models\HospitalDonar;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DonorRequestResource extends Resource
{
    protected static ?string $model = HospitalDonar::class;

    protected static ?string $navigationLabel = 'Donor Requests';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserPlus;

    protected static ?string $modelLabel = 'Donor Request';

    protected static ?string $pluralModelLabel = 'Donor Requests';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $hospitalId = Filament::auth()->user()?->hospitalProfile?->id;

        return parent::getEloquentQuery()
            ->where('hospital_profile_id', $hospitalId)
            ->with(['donorProfile.user']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('donorProfile.user.name')
                    ->label('Donor Name')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Unknown'),

                TextColumn::make('donorProfile.blood_group')
                    ->label('Blood Group')
                    ->badge()
                    ->color('danger'),

                TextColumn::make('donorProfile.user.phone')
                    ->label('Phone')
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('donorProfile.user.city')
                    ->label('City')
                    ->placeholder('—'),

                TextColumn::make('notes')
                    ->label('Message')
                    ->limit(40)
                    ->tooltip(fn (HospitalDonar $record) => $record->notes),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'accepted' => 'success',
                        'declined' => 'danger',
                        default => 'warning',
                    }),

                TextColumn::make('created_at')
                    ->label('Requested At')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'accepted' => 'Accepted',
                        'declined' => 'Declined',
                    ])
                    ->default('pending'),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approve donor request')
                    ->modalDescription('Are you sure you want to approve this donor request?')
                    ->visible(fn (HospitalDonar $record): bool => $record->status === 'pending')
                    ->action(function (HospitalDonar $record): void {
                        $record->update([
                            'status' => 'accepted',
                        ]);

                        $record->donorProfile?->user?->update([
                            'status' => 'active',
                        ]);
                    }),

                Action::make('decline')
                    ->label('Decline')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->form([
                        Textarea::make('notes')
                            ->label('Reason for declining (optional)')
                            ->rows(3),
                    ])
                    ->visible(fn (HospitalDonar $record): bool => $record->status === 'pending')
                    ->action(function (HospitalDonar $record, array $data): void {
                        $record->update([
                            'status' => 'declined',
                            'notes' => filled($data['notes'] ?? null)
                                ? $data['notes']
                                : $record->notes,
                        ]);
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDonorRequests::route('/'),
        ];
    }
}
