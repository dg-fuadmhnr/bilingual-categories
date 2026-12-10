<?php

namespace DgFuadmhnr\BilingualCategories\Filament\Resources\Categories;

use BackedEnum;
use DgFuadmhnr\BilingualCategories\CategoriesPlugin;
use DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\Pages\CreateCategory;
use DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\Pages\EditCategory;
use DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\Pages\ListCategories;
use DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\Schemas\CategoryForm;
use DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\Tables\CategoriesTable;
use DgFuadmhnr\BilingualCategories\Models\Category;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModel(): string
    {
        return config('bilingual-categories.model', static::$model);
    }

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return CategoriesPlugin::get()->getNavigationIcon() ?? Heroicon::OutlinedTag;
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return CategoriesPlugin::get()->getNavigationGroup();
    }

    public static function getNavigationSort(): ?int
    {
        return CategoriesPlugin::get()->getNavigationSort();
    }

    public static function getModelLabel(): string
    {
        return __('bilingual-categories::category.resource.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('bilingual-categories::category.resource.plural_label');
    }

    public static function form(Schema $schema): Schema
    {
        return CategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCategories::route('/'),
            'create' => CreateCategory::route('/create'),
            'edit' => EditCategory::route('/{record}/edit'),
        ];
    }
}
