<?php

namespace DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\Pages;

use DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\CategoryResource;
use DgFuadmhnr\BilingualCore\Concerns\HasLanguageTabs;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategories extends ListRecords
{
    use HasLanguageTabs;

    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
