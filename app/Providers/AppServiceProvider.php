<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Observers\ProductCategoryObserver;
use App\Observers\ProductObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        if (config('app.force_https') || str_contains(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        ProductCategory::observe(ProductCategoryObserver::class);
        Product::observe(ProductObserver::class);

        // Plain-text keys (e.g. labels Filament builds from field names) are translated from lang/*/admin_ui.php.
        $this->app['translator']->handleMissingKeysUsing(function (string $key, array $replace, ?string $locale) {
            if ($key === '' || (str_contains($key, '.') && ! str_contains($key, ' '))) {
                return null; // a real "file.key" translation key
            }
            $lines = \Illuminate\Support\Facades\Lang::get('admin_ui', [], $locale ?? app()->getLocale());

            return is_array($lines) ? ($lines[$key] ?? null) : null;
        });
        // Fields / columns / filters / entries without an explicit ->label() get Filament's default label
        // (built from the name) translated via admin_t(). An explicit ->label() later in the chain wins.
        // (Not translateLabel(): __('Customer') would load lang/*/customer.php on case-insensitive disks.)
        $fromName = fn (string $name) => admin_t((string) str($name)->kebab()->replace(['-', '_'], ' ')->ucfirst());
        foreach ([\Filament\Forms\Components\Field::class, \Filament\Tables\Filters\BaseFilter::class] as $component) {
            $component::configureUsing(fn ($c) => $c->label(fn () => $fromName((string) str($c->getName())->afterLast('.'))));
        }
        foreach ([\Filament\Tables\Columns\Column::class, \Filament\Infolists\Components\Entry::class] as $component) {
            $component::configureUsing(fn ($c) => $c->label(fn () => $fromName((string) str($c->getName())->beforeLast('.')->afterLast('.'))));
        }

        // Password reset email comes from the editable "password_reset" template.
        \Illuminate\Auth\Notifications\ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = url(route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()], false));

            return \App\Support\EmailTemplates::mailMessage('password_reset', [
                'name' => $notifiable->name ?? '',
                'expire_minutes' => config('auth.passwords.' . config('auth.defaults.passwords') . '.expire'),
            ], $url, $notifiable);
        });

        // Refresh cached admin sidebar counts as soon as a record changes.
        \Illuminate\Support\Facades\Event::listen(
            ['eloquent.saved: *', 'eloquent.deleted: *', 'eloquent.restored: *'],
            function (string $event, array $data) {
                if (($data[0] ?? null) instanceof \Illuminate\Database\Eloquent\Model) {
                    \App\Filament\Support\NavigationBadge::forget($data[0]);
                }
            }
        );
    }
}
