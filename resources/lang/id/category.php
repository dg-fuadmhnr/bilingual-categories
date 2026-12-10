<?php

return [
    'resource' => [
        'label' => 'Kategori',
        'plural_label' => 'Kategori',
    ],
    'sections' => [
        'information' => [
            'title' => 'Informasi Kategori',
            'description' => 'Isi informasi dasar kategori seperti nama, slug, dan deskripsi singkat.',
        ],
        'language' => [
            'title' => 'Bahasa & Relasi',
            'description' => 'Atur bahasa kategori dan pilih kategori induk untuk terjemahan.',
        ],
        'translation' => [
            'title' => 'Informasi Terjemahan',
            'description' => 'Lihat status terjemahan kategori dalam bahasa utama dan bahasa kedua.',
        ],
    ],
    'fields' => [
        'name' => 'Nama Kategori',
        'slug' => 'Slug',
        'description' => 'Deskripsi',
        'language' => 'Bahasa',
        'parent_id' => 'Kategori Induk',
        'translation_status' => 'Status Terjemahan',
    ],
    'helpers' => [
        'slug' => 'Gunakan huruf kecil dan tanda minus untuk URL kategori.',
        'language' => 'Kategori induk menggunakan bahasa utama. Bahasa kedua menjadi child.',
        'parent_id' => 'Pilih kategori bahasa utama yang akan diterjemahkan.',
    ],
    'placeholders' => [
        'description' => 'Deskripsi singkat kategori (opsional).',
    ],
    'translation_status' => [
        'available' => '✓ Terjemahan tersedia',
        'edit_secondary' => 'Edit terjemahan',
        'missing' => 'Belum ada terjemahan - Gunakan tombol "Terjemahkan Kategori" di header',
        'is_child' => 'Terjemahan dari kategori induk',
        'edit_primary' => 'Edit kategori induk',
    ],
    'table' => [
        'name' => 'Nama',
        'slug' => 'Slug',
        'slug_copied' => 'Slug berhasil disalin!',
        'language' => 'Bahasa',
        'parent' => 'Kategori Induk',
    ],
    'actions' => [
        'translate' => 'Terjemahkan Kategori',
        'translate_modal_heading' => 'Terjemahkan Kategori Ini',
        'translate_modal_description' => 'Apakah Anda yakin ingin membuat versi terjemahan untuk kategori ini dan langsung mengeditnya?',
        'back_to_parent' => 'Kembali ke Kategori Induk',
    ],
    'notifications' => [
        'translated_title' => 'Berhasil',
        'translated_body' => 'Terjemahan berhasil dibuat. Anda akan diarahkan ke halaman edit.',
    ],
];
