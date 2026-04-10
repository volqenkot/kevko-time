<?php

/**
 * Multi-Tenant: keine zusätzlichen „globalen“ Provider hinzufügen — jede Klasse kostet RAM pro Worker.
 * Filament/Fortify bleiben registriert, weil Admin/Auth feste Bestandteile sind.
 */
return [
    App\Providers\AppServiceProvider::class,
    App\Providers\FortifyServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
];
