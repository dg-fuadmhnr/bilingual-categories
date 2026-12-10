<?php

namespace DgFuadmhnr\BilingualCategories;

use DgFuadmhnr\BilingualCategories\Filament\Resources\Categories\CategoryResource;
use Filament\Contracts\Plugin;
use Filament\Panel;

class CategoriesPlugin implements Plugin
{
    protected ?string $navigationGroup = null;

    protected ?int $navigationSort = null;

    protected ?string $navigationIcon = null;

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'bilingual-categories';
    }

    public function navigationGroup(?string $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function getNavigationGroup(): ?string
    {
        return $this->navigationGroup ?? config('bilingual-categories.navigation.group', 'Content');
    }

    public function navigationSort(?int $sort): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function getNavigationSort(): ?int
    {
        return $this->navigationSort ?? config('bilingual-categories.navigation.sort', 2);
    }

    public function navigationIcon(?string $icon): static
    {
        $this->navigationIcon = $icon;

        return $this;
    }

    public function getNavigationIcon(): ?string
    {
        return $this->navigationIcon ?? config('bilingual-categories.navigation.icon');
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            CategoryResource::class,
        ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
