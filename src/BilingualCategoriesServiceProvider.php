<?php

namespace DgFuadmhnr\BilingualCategories;

use Spatie\LaravelPackageTools\Commands\InstallCommand;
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
            ->hasMigration('create_categories_table')
            ->hasInstallCommand(function (InstallCommand $command): void {
                $command
                    ->publishMigrations()
                    ->askToRunMigrations()
                    ->endWith(function (InstallCommand $command): void {
                        if (class_exists('BezhanSalleh\\FilamentShield\\FilamentShieldPlugin')
                            && $command->confirm('Generate Filament Shield permissions now?', true)) {
                            $command->call('shield:generate', ['--all' => true]);
                        }
                    })
                    ->askToStarRepoOnGitHub('dg-fuadmhnr/bilingual-categories');
            });
    }
}
