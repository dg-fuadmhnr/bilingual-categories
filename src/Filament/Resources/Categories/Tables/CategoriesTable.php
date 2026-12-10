<?php

namespace DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\Tables;

use DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\CategoryResource;
use DgFuadmhnr\BilingualCategories\Models\Category;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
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
            ->modifyQueryUsing(fn ($query) => $query->with(['parent', 'children']))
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

                TextColumn::make('translation_status')
                    ->label(__('bilingual-core::core.table.translation'))
                    ->badge()
                    ->state(function (Category $record) use ($defaultLocale, $secondaryLocale): string {
                        if ($record->isParentCategory()) {
                            return $record->hasTranslation($secondaryLocale)
                                ? __('bilingual-core::core.table.translated', ['locale' => strtoupper($secondaryLocale)])
                                : __('bilingual-core::core.table.missing_translation', ['locale' => strtoupper($secondaryLocale)]);
                        }

                        return $record->parent
                            ? __('bilingual-core::core.table.linked_parent', ['locale' => strtoupper($defaultLocale)])
                            : '-';
                    })
                    ->color(function (Category $record) use ($secondaryLocale): string {
                        if ($record->isParentCategory()) {
                            return $record->hasTranslation($secondaryLocale) ? 'success' : 'warning';
                        }

                        return $record->parent ? 'info' : 'gray';
                    }),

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
                Action::make('translate')
                    ->label(__('bilingual-core::core.table.translate_action'))
                    ->icon('heroicon-o-language')
                    ->color('success')
                    ->visible(fn (Category $record) => $record->isParentCategory() && ! $record->hasTranslation())
                    ->requiresConfirmation()
                    ->modalHeading(__('bilingual-categories::category.actions.translate_modal_heading'))
                    ->modalDescription(__('bilingual-categories::category.actions.translate_modal_description'))
                    ->action(function (Category $record) {
                        $translation = $record->createSecondaryTranslation();

                        Notification::make()
                            ->title(__('bilingual-categories::category.notifications.translated_title'))
                            ->body(__('bilingual-categories::category.notifications.translated_body'))
                            ->success()
                            ->send();

                        return redirect(CategoryResource::getUrl('edit', ['record' => $translation]));
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
