<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mandant (Multi-Tenancy)
    |--------------------------------------------------------------------------
    |
    | Pro Kunde eigene .env; TENANT_ID steuert Unterordner unter storage/tenants/{id}/.
    |
    */

    'tenant_id' => env('TENANT_ID'),

    /*
    | Verzeichnis für mandanten-.env-Dateien (siehe deploy/nginx-*.example).
    |
    */

    'configs_path' => env('TIMEFLOW_CONFIGS_PATH', base_path('configs')),

    /*
    |--------------------------------------------------------------------------
    | Lohnbüro (Payroll office)
    |--------------------------------------------------------------------------
    |
    | Default recipient for monthly payroll exports sent from the admin panel.
    |
    */

    'payroll_email' => env('TIMEFLOW_PAYROLL_EMAIL'),

];
