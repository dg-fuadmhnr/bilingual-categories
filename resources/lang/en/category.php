<?php

return [
    'resource' => [
        'label' => 'Category',
        'plural_label' => 'Categories',
    ],
    'sections' => [
        'information' => [
            'title' => 'Category Information',
            'description' => 'Fill in basic category details such as name, slug, and short description.',
        ],
        'language' => [
            'title' => 'Language & Relationship',
            'description' => 'Set the category language and select the primary parent for translations.',
        ],
        'translation' => [
            'title' => 'Translation Information',
            'description' => 'View translation status between primary and secondary languages.',
        ],
    ],
    'fields' => [
        'name' => 'Category Name',
        'slug' => 'Slug',
        'description' => 'Description',
        'language' => 'Language',
        'parent_id' => 'Parent Category',
        'translation_status' => 'Translation Status',
    ],
    'helpers' => [
        'slug' => 'Use lowercase letters and hyphens for the category URL.',
        'language' => 'Parent categories use the primary language; secondary language entries are linked as children.',
        'parent_id' => 'Select the primary language category to translate.',
    ],
    'placeholders' => [
        'description' => 'Short category description (optional).',
    ],
    'translation_status' => [
        'available' => '✓ Translation available',
        'edit_secondary' => 'Edit translation',
        'missing' => 'No translation yet — use the "Translate Category" button in the header',
        'is_child' => 'Translation of primary category',
        'edit_primary' => 'Edit primary category',
    ],
    'table' => [
        'name' => 'Name',
        'slug' => 'Slug',
        'slug_copied' => 'Slug copied!',
        'language' => 'Language',
        'parent' => 'Parent Category',
    ],
    'actions' => [
        'translate' => 'Translate Category',
        'translate_modal_heading' => 'Translate This Category',
        'translate_modal_description' => 'Create a translation linked as a child of this category and open it for editing?',
        'back_to_parent' => 'Back to Primary Category',
    ],
    'notifications' => [
        'translated_title' => 'Success',
        'translated_body' => 'Translation created. Redirecting to edit page.',
    ],
];
