<?php

namespace DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\Schemas;

use DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\CategoryResource;
use DgFuadmhnr\BilingualCategories\Models\Category;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(static::schema());
    }

    public static function schema(): array
    {
        return [
            Grid::make(3)
                ->schema([
                    Group::make()
                        ->schema([
                            static::buildCategoryInformationSection(),
                        ])
                        ->columnSpan(2),

                    Group::make()
                        ->schema([
                            static::buildLanguageSection(),
                            static::buildTranslationInfoSection(),
                        ])
                        ->columnSpan(1),
                ])
                ->columnSpanFull(),
        ];
    }

    protected static function buildCategoryInformationSection(): Section
    {
        return Section::make(__('bilingual-categories::category.sections.information.title'))
            ->schema([
                TextInput::make('name')
                    ->label(__('bilingual-categories::category.fields.name'))
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),

                TextInput::make('slug')
                    ->label(__('bilingual-categories::category.fields.slug'))
                    ->required()
                    ->rules([
                        function (Get $get, $livewire) {
                            return Rule::unique(Category::class, 'slug')
                                ->where('language', $get('language') ?? Category::defaultLocale())
                                ->ignore($livewire->record?->id);
                        },
                    ])
                    ->maxLength(255)
                    ->helperText(__('bilingual-categories::category.helpers.slug'))
                    ->live(onBlur: true),

                Textarea::make('description')
                    ->label(__('bilingual-categories::category.fields.description'))
                    ->rows(4)
                    ->placeholder(__('bilingual-categories::category.placeholders.description')),
            ])
            ->collapsible()
            ->description(__('bilingual-categories::category.sections.information.description'))
            ->icon(Heroicon::Tag);
    }

    protected static function buildLanguageSection(): Section
    {
        $defaultLocale = Category::defaultLocale();
        $secondaryLocale = Category::secondaryLocale();

        return Section::make(__('bilingual-categories::category.sections.language.title'))
            ->schema([
                Select::make('language')
                    ->label(__('bilingual-categories::category.fields.language'))
                    ->options(Category::supportedLocales())
                    ->default($defaultLocale)
                    ->required()
                    ->live()
                    ->disabled(fn ($record) => $record !== null)
                    ->afterStateUpdated(function (Set $set, ?string $state) use ($defaultLocale) {
                        if ($state === $defaultLocale) {
                            $set('parent_id', null);
                        }
                    })
                    ->helperText(__('bilingual-categories::category.helpers.language')),

                Select::make('parent_id')
                    ->label(__('bilingual-categories::category.fields.parent_id'))
                    ->relationship(
                        'parent',
                        'name',
                        fn (Builder $query) => $query
                            ->where('language', $defaultLocale)
                            ->whereNull('parent_id')
                    )
                    ->searchable()
                    ->preload()
                    ->visible(fn (Get $get) => $get('language') === $secondaryLocale)
                    ->required(fn (Get $get) => $get('language') === $secondaryLocale)
                    ->helperText(__('bilingual-categories::category.helpers.parent_id')),
            ])
            ->collapsible()
            ->description(__('bilingual-categories::category.sections.language.description'))
            ->icon(Heroicon::Language);
    }

    protected static function buildTranslationInfoSection(): Section
    {
        return Section::make(__('bilingual-categories::category.sections.translation.title'))
            ->schema([
                TextEntry::make('language_info')
                    ->label(__('bilingual-categories::category.fields.language'))
                    ->state(fn ($record) => static::getLanguageDisplayName($record)),

                TextEntry::make('parent_info')
                    ->label(__('bilingual-categories::category.fields.parent_id'))
                    ->state(fn ($record) => static::getParentCategoryInfo($record))
                    ->html()
                    ->visible(fn ($record) => $record && $record->parent_id !== null),

                TextEntry::make('translation_status')
                    ->label(__('bilingual-categories::category.fields.translation_status'))
                    ->state(fn ($record) => static::getTranslationStatus($record))
                    ->html()
                    ->visible(fn ($record) => $record !== null),
            ])
            ->collapsible()
            ->description(__('bilingual-categories::category.sections.translation.description'))
            ->icon(Heroicon::InformationCircle)
            ->visible(fn ($record) => $record !== null);
    }

    protected static function getLanguageDisplayName($record): string
    {
        $locales = Category::supportedLocales();

        if (! $record) {
            return $locales[Category::defaultLocale()] ?? strtoupper(Category::defaultLocale());
        }

        return $locales[$record->language] ?? strtoupper($record->language);
    }

    protected static function getParentCategoryInfo($record): string|HtmlString
    {
        if (! $record || ! $record->parent_id) {
            return '-';
        }

        $parent = $record->parent;

        if (! $parent) {
            return '-';
        }

        $url = CategoryResource::getUrl('edit', ['record' => $parent]);

        return new HtmlString(
            '<a href="'.$url.'" class="text-primary-600 hover:text-primary-700 hover:underline font-medium">'.
            e($parent->name).' ('.strtoupper(Category::defaultLocale()).')'.
            '</a>'
        );
    }

    protected static function getTranslationStatus($record): string|HtmlString
    {
        if (! $record) {
            return '-';
        }

        if ($record->isParentCategory()) {
            $translation = $record->translation(Category::secondaryLocale());

            if ($translation) {
                $url = CategoryResource::getUrl('edit', ['record' => $translation]);

                return new HtmlString(
                    '<div class="flex flex-col gap-2">'.
                    '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">'.
                    e(__('bilingual-categories::category.translation_status.available')).
                    '</span>'.
                    '<a href="'.$url.'" class="text-primary-600 hover:text-primary-700 hover:underline font-medium text-sm">'.
                    e(__('bilingual-categories::category.translation_status.edit_secondary')).
                    '</a>'.
                    '</div>'
                );
            }

            return new HtmlString(
                '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">'.
                e(__('bilingual-categories::category.translation_status.missing')).
                '</span>'
            );
        }

        if ($record->isChildCategory()) {
            $parent = $record->parent;

            if ($parent) {
                $url = CategoryResource::getUrl('edit', ['record' => $parent]);

                return new HtmlString(
                    '<div class="flex flex-col gap-2">'.
                    '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">'.
                    e(__('bilingual-categories::category.translation_status.is_child')).
                    '</span>'.
                    '<a href="'.$url.'" class="text-primary-600 hover:text-primary-700 hover:underline font-medium text-sm">'.
                    e(__('bilingual-categories::category.translation_status.edit_primary')).
                    '</a>'.
                    '</div>'
                );
            }
        }

        return '-';
    }
}
