<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

/** How to use the website, the customer / vendor / technician portals and this admin panel. */
class UserGuide extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static string $view = 'filament.pages.user-guide';

    protected static ?int $navigationSort = 99;

    public static function getNavigationGroup(): ?string
    {
        return admin_t('System');
    }

    public static function getNavigationLabel(): string
    {
        return admin_t('User guide');
    }

    public function getTitle(): string
    {
        return admin_t('User guide');
    }

    /** Admin link of a resource page, or null when the resource is not available to this user. */
    public function adminUrl(string $resource, string $page = 'index', array $params = []): ?string
    {
        try {
            return $resource::canViewAny() ? $resource::getUrl($page, $params) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /** A site link, or null when the route does not exist. */
    public function siteUrl(string $route, array $params = []): ?string
    {
        return \Illuminate\Support\Facades\Route::has($route) ? route($route, $params) : null;
    }
}
