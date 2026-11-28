<?php

namespace Tests\Feature;

use App\Http\Middleware\AdminSetLocale;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class AdminLocaleTest extends TestCase
{
    public function test_turkish_is_a_supported_admin_locale(): void
    {
        $this->assertContains('tr', AdminSetLocale::SUPPORTED);
    }

    public function test_spanish_is_not_a_supported_admin_locale(): void
    {
        $this->assertNotContains('es', AdminSetLocale::SUPPORTED);
    }

    public function test_middleware_applies_turkish_from_the_session(): void
    {
        App::setLocale('en');

        $request = Request::create('/admin');
        $request->setLaravelSession($this->app['session']->driver());
        $request->session()->put('locale', 'tr');

        app(AdminSetLocale::class)->handle($request, fn ($next) => response('ok'));

        $this->assertSame('tr', App::getLocale());
    }

    public function test_middleware_applies_turkish_from_the_cookie(): void
    {
        App::setLocale('en');

        $request = Request::create('/admin');
        $request->setLaravelSession($this->app['session']->driver());
        $request->cookies->set('filament_language_switcher_locale', 'tr');

        app(AdminSetLocale::class)->handle($request, fn ($next) => response('ok'));

        $this->assertSame('tr', App::getLocale());
    }

    public function test_middleware_rejects_spanish_and_falls_back_to_the_default_locale(): void
    {
        config(['app.locale' => 'nl']);
        App::setLocale('nl');

        $request = Request::create('/admin');
        $request->setLaravelSession($this->app['session']->driver());
        $request->session()->put('locale', 'es');

        app(AdminSetLocale::class)->handle($request, fn ($next) => response('ok'));

        $this->assertSame('nl', App::getLocale());
    }

    public function test_admin_panel_locale_middleware_runs_after_the_language_switcher(): void
    {
        $middleware = Filament::getPanel('admin')->getMiddleware();

        $this->assertContains(AdminSetLocale::class, $middleware);
        $this->assertGreaterThan(
            array_search(\CraftForge\FilamentLanguageSwitcher\Http\Middleware\SetLocale::class, $middleware),
            array_search(AdminSetLocale::class, $middleware),
        );
    }
}
