<?php

return [

    /*
    |--------------------------------------------------------------------------
    | File Watcher
    |--------------------------------------------------------------------------
    |
    | File changes will be automatically detected and reflected in the
    | Stache when using the `watch` command or the `STATAMIC_STACHE_WATCHER`
    | environment variable is set to `true`.
    |
    */

    'watcher' => env('STATAMIC_STACHE_WATCHER', true),

    /*
    |--------------------------------------------------------------------------
    | Stores
    |--------------------------------------------------------------------------
    |
    | Here you may define all of the Stache stores as well as their drivers
    | and paths. The "file" driver will be used by default for all
    | stores, but you are free to customize them however you wish.
    |
    */

    'stores' => [

        'entries' => [
            'class' => \Statamic\Stache\Stores\EntriesStore::class,
            'directory' => base_path('content/collections'),
            'lock_timeout' => 5,
        ],

        'terms' => [
            'class' => \Statamic\Stache\Stores\TermsStore::class,
            'directory' => base_path('content/taxonomies'),
            'lock_timeout' => 5,
        ],

        'collections' => [
            'class' => \Statamic\Stache\Stores\CollectionsStore::class,
            'directory' => base_path('content/collections'),
            'lock_timeout' => 5,
        ],

        'collection-trees' => [
            'class' => \Statamic\Stache\Stores\CollectionTreeStore::class,
            'directory' => base_path('content/trees/collections'),
            'lock_timeout' => 5,
        ],

        'globals' => [
            'class' => \Statamic\Stache\Stores\GlobalsStore::class,
            'directory' => base_path('content/globals'),
            'lock_timeout' => 5,
        ],

        'global-sets' => [
            'class' => \Statamic\Stache\Stores\GlobalSetStore::class,
            'directory' => base_path('content/globals'),
            'lock_timeout' => 5,
        ],

        'assets' => [
            'class' => \Statamic\Stache\Stores\AssetsStore::class,
            'directory' => base_path('content/assets'),
            'lock_timeout' => 5,
        ],

        'asset-containers' => [
            'class' => \Statamic\Stache\Stores\AssetContainersStore::class,
            'directory' => base_path('content/assets'),
            'lock_timeout' => 5,
        ],

        'taxonomies' => [
            'class' => \Statamic\Stache\Stores\TaxonomiesStore::class,
            'directory' => base_path('content/taxonomies'),
            'lock_timeout' => 5,
        ],

        'users' => [
            'class' => \Statamic\Stache\Stores\UsersStore::class,
            'directory' => base_path('users'),
            'lock_timeout' => 5,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Indexes
    |--------------------------------------------------------------------------
    |
    | Here you may define all of the indexes that will be built and used by
    | the Stache. You're free to define as many as you need. The `value`
    | is the name of the method on the model that will provide the value.
    |
    */

    'indexes' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Locks
    |--------------------------------------------------------------------------
    |
    | Here you may define the lock store that will be used to prevent
    | concurrent updates to the Stache. You may use any of the cache
    | stores defined in your cache configuration file.
    |
    */

    'locks' => [
        'store' => env('STATAMIC_STACHE_LOCK_STORE'),
        'timeout' => 5,
    ],

];