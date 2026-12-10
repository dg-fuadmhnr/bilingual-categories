<?php

namespace DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\Pages;

use DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\CategoryResource;
use DgFuadmhnr\BilingualCategories\Models\Category;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $language = $data['language'] ?? $this->record->language;

        if ($language === Category::defaultLocale()) {
            $data['parent_id'] = null;
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->buildTranslateCategoryAction(),
            $this->buildBackToParentAction(),
            DeleteAction::make(),
        ];
    }

    protected function buildTranslateCategoryAction(): Action
    {
        return Action::make('translateCategory')
            ->label(__('bilingual-categories::category.actions.translate'))
            ->icon('heroicon-o-language')
            ->color('success')
            ->visible(fn () => $this->canCreateTranslation())
            ->requiresConfirmation()
            ->modalHeading(__('bilingual-categories::category.actions.translate_modal_heading'))
            ->modalDescription(__('bilingual-categories::category.actions.translate_modal_description'))
            ->action(function () {
                $secondaryCategory = $this->createSecondaryTranslation();

                Notification::make()
                    ->title(__('bilingual-categories::category.notifications.translated_title'))
                    ->body(__('bilingual-categories::category.notifications.translated_body'))
                    ->success()
                    ->send();

                $this->redirect(CategoryResource::getUrl('edit', ['record' => $secondaryCategory]));
            });
    }

    protected function buildBackToParentAction(): Action
    {
        return Action::make('backToParent')
            ->label(__('bilingual-categories::category.actions.back_to_parent'))
            ->icon('heroicon-o-arrow-left')
            ->color('gray')
            ->visible(fn () => $this->record->isChildCategory())
            ->url(fn () => CategoryResource::getUrl('edit', ['record' => $this->record->parent]));
    }

    protected function canCreateTranslation(): bool
    {
        return $this->record->isParentCategory()
            && ! $this->record->translation(Category::secondaryLocale());
    }

    protected function createSecondaryTranslation(): Category
    {
        $secondaryLocale = Category::secondaryLocale();

        return Category::create([
            'name' => $this->record->name.' ('.strtoupper($secondaryLocale).')',
            'slug' => $this->generateUniqueSlug($secondaryLocale),
            'language' => $secondaryLocale,
            'parent_id' => $this->record->id,
            'description' => $this->record->description,
        ]);
    }

    protected function generateUniqueSlug(string $locale): string
    {
        $baseSlug = $this->record->slug.'-'.$locale;
        $slug = $baseSlug;
        $counter = 1;

        while (Category::where('slug', $slug)->where('language', $locale)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
