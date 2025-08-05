<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Control Panel
    |--------------------------------------------------------------------------
    |
    | Whether the Control Panel should be enabled. If this is disabled, you
    | will not be able to access the Control Panel at the defined route.
    |
    */

    'enabled' => env('STATAMIC_CP_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Control Panel Route
    |--------------------------------------------------------------------------
    |
    | This is the URI path where the Control Panel will be accessible from.
    | Feel free to change this path to anything you like. Note that this
    | won't affect any redirects or named routes; they'll still use cp.
    |
    */

    'route' => env('STATAMIC_CP_ROUTE', 'cp'),

    /*
    |--------------------------------------------------------------------------
    | Control Panel Middleware
    |--------------------------------------------------------------------------
    |
    | These middleware will get run on every Control Panel request.
    |
    */

    'middleware' => [
        'web',
        'statamic.cp.authenticated',
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    |
    | The numbers of items to show on each paginated page.
    |
    */

    'pagination_size' => 50,

    /*
    |--------------------------------------------------------------------------
    | Links to Display in the Control Panel Nav
    |--------------------------------------------------------------------------
    |
    | Each item in the array should contain "display" and "url" keys.
    | The "display" is what will be displayed in the nav, and "url" is what it will link to.
    |
    */

    'nav' => [
        // 'Dashboard' => cp_route('dashboard'),
        // 'Collections' => cp_route('collections.index'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Start Page
    |--------------------------------------------------------------------------
    |
    | When a user logs into the Control Panel, they will be taken here.
    | For example: "dashboard", "collections.pages.index", etc.
    |
    */

    'start_page' => 'dashboard',

    /*
    |--------------------------------------------------------------------------
    | Control Panel Date Format
    |--------------------------------------------------------------------------
    |
    | When dates are displayed in the Control Panel, this format will be used.
    | Any PHP date formatting string is acceptable.
    |
    | https://www.php.net/manual/en/function.date.php
    |
    */

    'date_format' => 'Y-m-d',

    /*
    |--------------------------------------------------------------------------
    | Widgets
    |--------------------------------------------------------------------------
    |
    | Here you may define any number of dashboard widgets. You're free to
    | use the same widget multiple times in different configurations.
    |
    */

    'widgets' => [
        [
            'type' => 'getting_started',
            'width' => 'full',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | White Labeling
    |--------------------------------------------------------------------------
    |
    | When you want to replace the Statamic name, logo, favicon, etc. in the
    | Control Panel with your own. Set these values to point to your images.
    |
    */

    'custom_logo_url' => null,

    'custom_favicon_url' => null,

    'custom_css_url' => null,

];