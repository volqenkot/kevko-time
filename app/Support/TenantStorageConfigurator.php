<?php

namespace App\Support;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;

/**
 * Leitet app-Daten (local/public Disks) nach storage/tenants/{tenant_id}/ um.
 */
class TenantStorageConfigurator
{
    public static function apply(?string $tenantId): void
    {
        if ($tenantId === null || $tenantId === '') {
            return;
        }

        $tenantId = preg_replace('/[^a-zA-Z0-9._-]/', '', $tenantId) ?? '';
        if ($tenantId === '') {
            return;
        }

        $base = storage_path('tenants/'.$tenantId);

        foreach ([
            'app/private',
            'app/public',
            'framework/cache/data',
            'framework/sessions',
            'framework/views',
            'logs',
        ] as $sub) {
            File::ensureDirectoryExists($base.'/'.$sub);
        }

        Config::set('filesystems.disks.local.root', $base.'/app/private');
        Config::set('filesystems.disks.public.root', $base.'/app/public');

        $logPath = $base.'/logs/laravel.log';
        Config::set('logging.channels.single.path', $logPath);
        Config::set('logging.channels.daily.path', $base.'/logs/laravel.log');
    }
}
