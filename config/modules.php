<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Modules folder
    |--------------------------------------------------------------------------
    |
    | Every folder in here with a module.json file is a module. Its PHP
    | classes live under the Modules\{Name} namespace.
    |
    */

    'path' => base_path('modules'),

    /*
    |--------------------------------------------------------------------------
    | Statuses file
    |--------------------------------------------------------------------------
    |
    | Which modules are switched on. `php artisan module:enable` and
    | `module:disable` write this file, so commit it with your code.
    |
    */

    'statuses' => base_path('modules/statuses.json'),

    /*
    |--------------------------------------------------------------------------
    | Switched off by environment
    |--------------------------------------------------------------------------
    |
    | A comma-separated list of modules to switch off on this server only,
    | whatever the statuses file says. Example: MODULES_DISABLED=Roles
    |
    */

    'disabled' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('MODULES_DISABLED', '')),
    ))),

];
