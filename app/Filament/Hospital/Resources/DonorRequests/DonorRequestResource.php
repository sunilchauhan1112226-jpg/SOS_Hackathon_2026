<?php

namespace App\Filament\Hospital\Resources\DonorRequests;

use App\Filament\Hospital\Resources\DonorRequests\Pages\CreateDonorRequest;
use App\Filament\Hospital\Resources\DonorRequests\Pages\EditDonorRequest;
use App\Filament\Hospital\Resources\DonorRequests\Pages\ListDonorRequests;
use App\Filament\Hospital\Resources\DonorRequests\Schemas\DonorRequestForm;
use App\Filament\Hospital\Resources\DonorRequests\Tables\DonorRequestsTable;
use App\Models\DonorRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DonorRequestResource extends Resource
{
    protected static ?string $model = DonorRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'HospitalDonar';

    public static function form(Schema $schema): Schema
    {
        return DonorRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonorRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDonorRequests::route('/'),
            'create' => CreateDonorRequest::route('/create'),
            'edit' => EditDonorRequest::route('/{record}/edit'),
        ];
    }
}
