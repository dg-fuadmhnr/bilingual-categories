# Bilingual Categories (`dg-fuadmhnr/bilingual-categories`)

Multilingual (**ID / EN**) Categories module for **Filament 4 / 5** using a parent-child translation structure, with full **Filament Shield** RBAC compatibility.

---

## Requirements

- PHP **8.2+**
- Laravel **11.x / 12.x / 13.x**
- Filament **4.x / 5.x**

---

## Installation

### 1. Require the package

```bash
composer require dg-fuadmhnr/bilingual-categories
```

*(This automatically installs `dg-fuadmhnr/bilingual-core`.)*

### 2. Publish and run migrations

```bash
php artisan vendor:publish --tag="bilingual-categories-migrations"
php artisan migrate
```

### 3. Register the Filament Plugin

Open your `PanelProvider` (e.g. `app/Providers/Filament/AdminPanelProvider.php`) and add `CategoriesPlugin::make()`:

```php
use DgFuadmhnr\BilingualCategories\CategoriesPlugin;
use Filament\Panel;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugins([
            CategoriesPlugin::make(),
        ]);
}
```

### 4. Generate RBAC Permissions (Filament Shield)

If your project uses `bezhansalleh/filament-shield`, run:

```bash
php artisan shield:generate --all
```

Shield will automatically detect `CategoryResource` and generate its permissions and policy.

---

## Customization

### Fluent Plugin Options

```php
CategoriesPlugin::make()
    ->navigationGroup('Content')
    ->navigationSort(2)
    ->navigationIcon('heroicon-o-tag')
```

### Publish Config & Translations (Optional)

```bash
php artisan vendor:publish --tag="bilingual-categories-config"
php artisan vendor:publish --tag="bilingual-categories-translations"
```

---

## Usage in Application Code

```php
use DgFuadmhnr\BilingualCategories\Models\Category;

// Fetch all primary (Indonesian) categories
$categories = Category::query()
    ->where('language', Category::defaultLocale())
    ->whereNull('parent_id')
    ->get();

// Find a category by slug & locale, then get its translation
$category = Category::where('slug', 'berita')
    ->where('language', 'id')
    ->first();

$englishCategory = $category?->translation('en');
```

---

## License

MIT
