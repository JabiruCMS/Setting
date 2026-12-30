# Setting Module

## v13.3 (2026-12-30)
 * [FEATURE] the sign-in, registration and password pages are always rendered by the administration theme, also when the frontend theme or the application has a `layouts/account` view of its own. Only an admin theme without that view (AdminLTE) leaves them to the frontend theme
 * [FEATURE] a site can run without a frontend theme. With no theme chosen in the settings, or one that is not installed, the admin theme renders the public side, and the site's address shows the admin theme's `landing` view (or leads to the sign-in page when the theme has none)
 * [REMOVED] Flatly as the built-in fallback theme; a fresh install no longer selects it

## v13.2.1 (2026-12-30)
 * Czech label of the permission to list settings

## v13.2 (2026-12-30)
 * [FEATURE] the module holds its own translation strings, with Czech added; update together with the Translation module v13.2, which no longer carries them

## v13.1 (2026-12-28)
 * [FEATURE] the admin theme renders the sign-in, registration and password pages when no frontend theme has a `layouts/account` view
 * [BUG] the administration under a locale prefix (`/en/backend/...` when the default locale is hidden in addresses) got the frontend theme and failed with "View not found"

## v13.0 (2026-12-06)
 * JabiruCMS 13: Laravel 13 and PHP 8.5

## v3.6.0
 * [ADDED] New <code>@hasSetting()</code> and <code>@endHasSetting</code> directives
 * [ADDED] Laravel 5.6 compatibility

## v3.5.3
 * [ADDED] New setting type media-single

## v3.4.0
 * [CHANGED] Fix settings with falsey values not getting returned
 * [CHANGED] Using new <code>remember</code> method in the <code>CacheSettingDecorator</code> class

## v3.1.0
 * [CHANGED] Checking for null value instead of empty for non translatable settings
 * [CHANGED] Escaping the output of the @setting blade directive

## v3.0.3
 * [CHANGED] Make setting value nullable

## v3.0.0
 * [CHANGED] Fixing active class on settings module list sidebar
 * [CHANGED] The setting menu item weight has been changed to <code>20</code>.

## v2.5.0
 * [CHANGED] Using the @push js stacks over the scripts section
 * [CHANGED] Using the @push css stacks over the styles section

## v2.0.0
 * [ADDED] Laravel 5.2 compatibility
 * [ADDED] Add ability to set a plain setting value via <code>Modules\Setting\Support\Settings</code>
 * [ADDED] new <code>@setting()</code> blade directive
 * [CHANGED] Using new more flexible way of handle permissions via middleware
 * [REMOVED] Removing laracasts/flash dependency
 * [REMOVED] <code>Setting</code> contract has been moved to the Setting module
