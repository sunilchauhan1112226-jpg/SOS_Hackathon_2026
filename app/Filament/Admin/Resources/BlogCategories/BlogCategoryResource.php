<?php

namespace App\Filament\Admin\Resources\BlogCategories;

use App\Filament\Admin\Resources\BlogCategories\Pages\CreateBlogCategory as PagesCreateBlogCategory;
use App\Filament\Admin\Resources\BlogCategories\Pages\EditBlogCategory as PagesEditBlogCategory;
use App\Filament\Admin\Resources\BlogCategories\Pages\ListBlogCategories as PagesListBlogCategories;
use App\Filament\Admin\Resources\BlogCategories\Schemas\BlogCategoryForm as SchemasBlogCategoryForm;
use App\Filament\Admin\Resources\BlogCategories\Tables\BlogCategoriesTable as TablesBlogCategoriesTable;
use App\Filament\Resources\BlogCategories\Pages\CreateBlogCategory;
use App\Filament\Resources\BlogCategories\Pages\EditBlogCategory;
use App\Filament\Resources\BlogCategories\Pages\ListBlogCategories;
use App\Filament\Resources\BlogCategories\Schemas\BlogCategoryForm;
use App\Filament\Resources\BlogCategories\Tables\BlogCategoriesTable;
use App\Models\BlogCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BlogCategoryResource extends Resource
{
    protected static ?string $model = BlogCategory::class;

    protected static string|UnitEnum|null $navigationGroup = 'Blogs';


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $recordTitleAttribute = 'blogcategory';

    public static function form(Schema $schema): Schema
    {
        return SchemasBlogCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TablesBlogCategoriesTable::configure($table);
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
            'index' => PagesListBlogCategories::route('/'),
            'create' => PagesCreateBlogCategory::route('/create'),
            'edit' => PagesEditBlogCategory::route('/{record}/edit'),
        ];
    }
}
