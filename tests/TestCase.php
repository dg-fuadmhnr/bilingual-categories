<?php

namespace DgFuadmhnr\BilingualCategories\Tests;

use DgFuadmhnr\BilingualCategories\BilingualCategoriesServiceProvider;
use DgFuadmhnr\BilingualCore\BilingualCoreServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        $migration = include __DIR__.'/../database/migrations/create_categories_table.php.stub';
        $migration->up();
    }

    protected function getPackageProviders($app): array
    {
        return [
            BilingualCoreServiceProvider::class,
            BilingualCategoriesServiceProvider::class,
        ];
    }
}
