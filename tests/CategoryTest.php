<?php

use DgFuadmhnr\BilingualCategories\CategoriesPlugin;
use DgFuadmhnr\BilingualCategories\Models\Category;

it('creates a secondary translation for a category', function () {
    $category = Category::create([
        'name' => 'Teknologi',
        'slug' => 'teknologi',
        'language' => 'id',
    ]);

    $english = $category->createSecondaryTranslation();

    expect($english->language)->toBe('en')
        ->and($english->parent_id)->toBe($category->id)
        ->and($english->slug)->toBe('teknologi-en')
        ->and($category->translation('en')->id)->toBe($english->id);
});

it('configures the CategoriesPlugin fluently', function () {
    $plugin = CategoriesPlugin::make()
        ->navigationGroup('Blog')
        ->navigationSort(5);

    expect($plugin->getId())->toBe('bilingual-categories')
        ->and($plugin->getNavigationGroup())->toBe('Blog')
        ->and($plugin->getNavigationSort())->toBe(5);
});
