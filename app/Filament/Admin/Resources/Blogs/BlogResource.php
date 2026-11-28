<?php

namespace App\Filament\Admin\Resources\Blogs;

use App\Filament\Admin\Resources\Blogs\Pages\CreateBlog as PagesCreateBlog;
use App\Filament\Admin\Resources\Blogs\Pages\EditBlog as PagesEditBlog;
use App\Filament\Admin\Resources\Blogs\Pages\ListBlogs as PagesListBlogs;
use App\Filament\Admin\Resources\Blogs\Schemas\BlogForm as SchemasBlogForm;
use App\Filament\Admin\Resources\Blogs\Tables\BlogsTable as TablesBlogsTable;
use App\Filament\Resources\Blogs\Pages\CreateBlog;
use App\Filament\Resources\Blogs\Pages\EditBlog;
use App\Filament\Resources\Blogs\Pages\ListBlogs;
use App\Filament\Resources\Blogs\Schemas\BlogForm;
use App\Filament\Resources\Blogs\Tables\BlogsTable;
use App\Models\Blog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;

    protected static string|UnitEnum|null $navigationGroup = 'Blogs';


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static ?string $recordTitleAttribute = 'blog';

    public static function form(Schema $schema): Schema
    {
        return SchemasBlogForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TablesBlogsTable::configure($table);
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
            'index' => PagesListBlogs::route('/'),
            'create' => PagesCreateBlog::route('/create'),
            'edit' => PagesEditBlog::route('/{record}/edit'),
        ];
    }
}
