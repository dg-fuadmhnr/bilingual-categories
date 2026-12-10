<?php

namespace DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\Pages;

use DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\CategoryResource;
use DgFuadmhnr\BilingualCategories\Models\Category;
use Filament\Resources\Pages\CreateRecord;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $language = $data['language'] ?? Category::defaultLocale();

        if ($language === Category::defaultLocale()) {
            $data['parent_id'] = null;
        }

        return $data;
    }
}
