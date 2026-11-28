<?php

namespace App\Filament\Admin\Resources\ContactLifeLinks;

use App\Filament\Admin\Resources\ContactLifeLinks\Pages\EditContactLifeLink;
use App\Filament\Admin\Resources\ContactLifeLinks\Pages\ListContactLifeLinks;
use App\Filament\Admin\Resources\ContactLifeLinks\Pages\ViewContactLifeLink;
use App\Filament\Admin\Resources\ContactLifeLinks\Schemas\ContactLifeLinkForm;
use App\Filament\Admin\Resources\ContactLifeLinks\Tables\ContactLifeLinksTable;
use App\Filament\Resources\ContactLifeLinks\Tables\ContactLifeLinksTable as TablesContactLifeLinksTable;
use App\Models\ContactLifeLink;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ContactLifeLinkResource extends Resource
{
    protected static ?string $model = ContactLifeLink::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'Contact Submissions';

    protected static ?string $pluralModelLabel = 'Contact Submissions';

    protected static string|UnitEnum|null $navigationGroup = 'Inquiries';

    public const SUBJECTS = [
        'request'  => 'Urgent Blood Request',
        'donate'   => 'Become a Blood Donor',
        'campaign' => 'Organize a Donation Camp',
        'other'    => 'General Inquiry',
    ];

    public static function form(Schema $schema): Schema
    {
        return ContactLifeLinkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContactLifeLinksTable ::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContactLifeLinks::route('/'),
            'view'  => ViewContactLifeLink::route('/{record}'),
            'edit'  => EditContactLifeLink::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
