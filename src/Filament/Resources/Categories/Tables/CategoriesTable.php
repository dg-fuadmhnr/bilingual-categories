<?php

namespace DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\Tables;

use DgFuadmhnr\BilingualCategories\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        $defaultLocale = Category::defaultLocale();
        $secondaryLocale = Category::secondaryLocale();

        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('parent'))
            ->columns([
                TextColumn::make('name')
                    ->label(__('bilingual-categories::category.table.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->label(__('bilingual-categories::category.table.slug'))
                    ->searchable()
                    ->copyable()
                    ->copyMessage(__('bilingual-categories::category.table.slug_copied')),

                TextColumn::make('language')
                    ->label(__('bilingual-categories::category.table.language'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        $defaultLocale => __('bilingual-core::core.badges.id'),
                        $secondaryLocale => __('bilingual-core::core.badges.en'),
                        default => strtoupper($state),
                    })
                    ->colors([
                        'success' => $defaultLocale,
                        'info' => $secondaryLocale,
                    ])
                    ->sortable(),

                TextColumn::make('parent.name')
                    ->label(__('bilingual-categories::category.table.parent'))
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->formatStateUsing(fn (?string $state) => $state ? $state.' ('.strtoupper($defaultLocale).')' : '-'),
            ])
            ->filters([
                SelectFilter::make('language')
                    ->label(__('bilingual-core::core.filters.language'))
                    ->options(Category::supportedLocales())
                    ->default($defaultLocale)
                    ->query(function ($query, array $data) use ($defaultLocale, $secondaryLocale) {
                        if (($data['value'] ?? null) === $defaultLocale) {
                            return $query->where('language', $defaultLocale)->whereNull('parent_id');
                        }

                        if (($data['value'] ?? null) === $secondaryLocale) {
                            return $query->where('language', $secondaryLocale)->whereNotNull('parent_id');
                        }

                        return $query;
                    })
                    ->indicator(__('bilingual-core::core.filters.language')),
            ], layout: FiltersLayout::AboveContent)
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
