<?php

namespace DgFuadmhnr\BilingualCategories;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class BilingualCategoriesServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('bilingual-categories')
            ->hasConfigFile()
            ->hasTranslations()
            ->hasMigration('create_categories_table');
    }
}
