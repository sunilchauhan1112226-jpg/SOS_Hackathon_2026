<?php

namespace App\Filament\Admin\Resources\BloodRequests;

use App\Filament\Admin\Resources\BloodRequests\Pages\EditBloodRequest;
use App\Filament\Admin\Resources\BloodRequests\Pages\ListBloodRequests;
use App\Filament\Admin\Resources\BloodRequests\Pages\ViewBloodRequest;
use App\Filament\Admin\Resources\BloodRequests\Schemas\BloodRequestForm;
use App\Filament\Admin\Resources\BloodRequests\Tables\BloodRequestsTable;
use App\Models\BloodRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class BloodRequestResource extends Resource
{
    protected static ?string $model = BloodRequest::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationLabel = 'Blood Requests';

    protected static ?string $pluralModelLabel = 'Blood Requests';

    protected static string|UnitEnum|null $navigationGroup = 'Inquiries';

    public const BLOOD_GROUPS = [
        'A+'  => 'A+',
        'A-'  => 'A-',
        'B+'  => 'B+',
        'B-'  => 'B-',
        'O+'  => 'O+',
        'O-'  => 'O-',
        'AB+' => 'AB+',
        'AB-' => 'AB-',
    ];

    public const URGENCIES = [
        'critical'  => 'Critical (Within 2 Hours)',
        'urgent'    => 'Urgent (Today)',
        'scheduled' => 'Scheduled Surgery',
    ];

    public const STATUSES = [
        'open'      => 'Open',
        'fulfilled' => 'Fulfilled',
        'cancelled' => 'Cancelled',
    ];

    public static function form(Schema $schema): Schema
    {
        return BloodRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BloodRequestsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBloodRequests::route('/'),
            'view'  => ViewBloodRequest::route('/{record}'),
            'edit'  => EditBloodRequest::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
