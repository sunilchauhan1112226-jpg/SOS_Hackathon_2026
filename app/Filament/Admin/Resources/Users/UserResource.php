<?php

namespace App\Filament\Admin\Resources\Users;

use App\Enums\UserRole;
use App\Filament\Admin\Resources\Users\Pages;
use App\Models\User;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationLabel    = 'Hospitals';
    protected static ?string $modelLabel         = 'Hospital';
    protected static ?string $pluralModelLabel   = 'Hospitals';
    protected static ?string $recordTitleAttribute = 'name';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('role', UserRole::Hospital->value);
    }

    public static function getRecordTitle(?Model $record): string|Htmlable|null
    {
        return $record?->hospitalProfile?->hospital_name ?? $record?->name;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('role')
                ->default(UserRole::Hospital->value),

            Section::make('Account')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Contact Person')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('phone')
                        ->tel()
                        ->maxLength(20),

                    TextInput::make('email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),

                    TextInput::make('city')
                        ->required()
                        ->maxLength(100),

                    TextInput::make('password')
                        ->password()
                        ->revealable()
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->helperText('Leave blank when editing to keep the current password.')
                        ->maxLength(255),

                    Select::make('status')
                        ->options([
                            'pending'   => 'Pending',
                            'active'    => 'Active',
                            'rejected'  => 'Rejected',
                            'suspended' => 'Suspended',
                        ])
                        ->default('active')
                        ->required(),
                ]),

            Section::make('Hospital Details')
                ->relationship('hospitalProfile')
                ->columns(2)
                ->schema([
                    TextInput::make('hospital_name')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('license_number')
                        ->required()
                        ->unique('hospital_profiles', 'license_number', ignoreRecord: true)
                        ->maxLength(255),

                    TextInput::make('contact_person')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('website')
                        ->url()
                        ->maxLength(255),

                    Textarea::make('address')
                        ->required()
                        ->columnSpanFull()
                        ->rows(3),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('hospitalProfile.hospital_name')
                    ->label('Hospital')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Contact Person')
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),

                Tables\Columns\TextColumn::make('city')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (mixed $state): string => match ($state instanceof \BackedEnum ? $state->value : $state) {
                        'pending'               => 'warning',
                        'active'                => 'success',
                        'rejected', 'suspended' => 'danger',
                        default                 => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending'   => 'Pending',
                        'active'    => 'Active',
                        'rejected'  => 'Rejected',
                        'suspended' => 'Suspended',
                    ]),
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

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'view'   => Pages\ViewUser::route('/{record}'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
