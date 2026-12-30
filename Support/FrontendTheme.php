<?php

namespace Modules\Setting\Support;

class FrontendTheme
{
    /**
     * The name of the site's frontend theme, or null when the site has none: no theme is chosen in the
     * settings, or the chosen one is not installed. An application without a public side runs this way,
     * and the admin theme then renders the little that is left of it (the landing page, the error pages).
     */
    public static function name(): ?string
    {
        $name = (string) app('setting.settings')->get('core::template');

        return $name !== '' && app('stylist')->has($name) ? $name : null;
    }
}
