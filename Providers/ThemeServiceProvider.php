<?php

namespace Modules\Setting\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Setting\Support\FrontendTheme;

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

        $adminTheme = $this->app['config']->get('asgard.core.core.admin-theme');

        if ($this->inAdministration() || $this->adminThemeRendersAccountPages()) {
            return $this->app['stylist']->activate($adminTheme, true);
        }

        // A site without a frontend theme has no public side of its own. The admin theme renders
        // what is left of it: the landing page and the error pages.
        $this->app['stylist']->activate(FrontendTheme::name() ?? $adminTheme, true);
    }

    /**
     * The sign-in, registration and password pages are public routes, but they belong to the administration,
     * so the admin theme renders them, whatever the frontend theme or the application contains. Only an
     * admin theme without a layouts/account view (AdminLTE) leaves them to the frontend theme.
     */
    private function adminThemeRendersAccountPages(): bool
    {
        if (! $this->onAccountPages()) {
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
