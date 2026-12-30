<?php

use Illuminate\Routing\Router;
use Modules\Setting\Support\FrontendTheme;

/*
 | A site without a frontend theme has no public pages of its own. Its address then shows a plain
 | landing page, so the application can serve as an internal tool. A site with a theme is not touched:
 | its own module decides what the homepage is.
 */
/** @var Router $router */
if (FrontendTheme::name() === null) {
    $router->get('/', ['as' => 'landing', 'uses' => 'LandingController@index']);
}
