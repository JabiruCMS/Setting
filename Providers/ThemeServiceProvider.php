<?php

namespace Modules\Setting\Providers;

use Illuminate\Support\ServiceProvider;

class ThemeServiceProvider extends ServiceProvider
{
    /**
     * URL prefix of the User module's sign-in, registration and password pages
     */
    private const ACCOUNT_PAGES_PREFIX = 'auth';

    /**
     * Register the service provider.
     * @return void
     */
    public function register()
    {
        $this->registerAllThemes();
        $this->setActiveTheme();
    }

    /**
     * Set the active theme based on the settings
     */
    private function setActiveTheme()
    {
        if ($this->app->runningInConsole() || ! app('asgard.isInstalled')) {
            return;
        }

        if ($this->inAdministration()) {
            $themeName = $this->app['config']->get('asgard.core.core.admin-theme');

            return $this->app['stylist']->activate($themeName, true);
        }

        $themeName = $this->app['setting.settings']->get('core::template', null, 'Flatly');
        $this->app['stylist']->activate($themeName, true);

        if ($this->adminThemeProvidesAccountPages()) {
            $this->app['stylist']->activate($this->app['config']->get('asgard.core.core.admin-theme'), true);
        }
    }

    /**
     * The sign-in, registration and password pages are public routes, but they belong to the administration.
     * A frontend theme (or the application) with its own layouts/account view keeps rendering them, as before.
     * Only when neither has one, and the admin theme ships it, does the admin theme take those pages over.
     */
    private function adminThemeProvidesAccountPages(): bool
    {
        if (! $this->onAccountPages() || $this->app['view']->exists('layouts.account')) {
            return false;
        }

        $adminTheme = $this->app['config']->get('asgard.core.core.admin-theme');

        return $this->app['stylist']->has($adminTheme)
            && is_file($this->app['stylist']->get($adminTheme)->getPath() . '/views/layouts/account.blade.php');
    }

    /**
     * Check if the request is for one of the account pages
     */
    private function onAccountPages(): bool
    {
        return $this->firstSegmentAfterLocale() === self::ACCOUNT_PAGES_PREFIX;
    }

    /**
     * Check if we are in the administration
     */
    private function inAdministration(): bool
    {
        return $this->firstSegmentAfterLocale() === $this->app['config']->get('asgard.core.core.admin-prefix');
    }

    /**
     * The first part of the address, not counting a locale in front of it. The default locale can be
     * hidden in addresses while the others are shown, so "backend/..." and "en/backend/..." are both the administration.
     */
    private function firstSegmentAfterLocale(): ?string
    {
        $request = $this->app['request'];
        $locales = array_keys((array) config('laravellocalization.supportedLocales', []));

        return $request->segment(in_array($request->segment(1), $locales, true) ? 2 : 1);
    }

    /**
     * Register all themes with activating them
     */
    private function registerAllThemes()
    {
        $directories = $this->app['files']->directories(config('stylist.themes.paths', [base_path('/Themes')])[0]);

        foreach ($directories as $directory) {
            $this->app['stylist']->registerPath($directory);
        }
    }
}
