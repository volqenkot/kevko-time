<?php

namespace App\Support;

use Illuminate\Foundation\Application;
use Illuminate\Support\Str;

/**
 * Wählt die .env-Datei vor dem Laravel-Bootstrap:
 * 1) Nginx/PHP-FPM: fastcgi_param TIME_FLOW_ENV_FILE /pfad/zur.env;
 * 2) CLI: Umgebungsvariable TIME_FLOW_ENV_FILE oder TIMEFLOW_ENV_FILE
 * 3) HTTP: Hostname-Zuordnung in config/tenants.php (hosts → Pfad)
 * 4) Standard: Projekt-Root /.env
 */
class TenantEnvironmentLoader
{
    public static function configure(Application $app): void
    {
        $path = self::resolveEnvFilePath($app);

        if ($path !== null && is_readable($path)) {
            $app->useEnvironmentPath(dirname($path));
            $app->loadEnvironmentFrom(basename($path));
        }
    }

    private static function resolveEnvFilePath(Application $app): ?string
    {
        $fromServer = $_SERVER['TIME_FLOW_ENV_FILE'] ?? null;
        if (is_string($fromServer) && $fromServer !== '' && is_readable($fromServer)) {
            return $fromServer;
        }

        foreach (['TIME_FLOW_ENV_FILE', 'TIMEFLOW_ENV_FILE'] as $key) {
            $fromEnv = getenv($key);
            if (is_string($fromEnv) && $fromEnv !== '' && is_readable($fromEnv)) {
                return $fromEnv;
            }
        }

        if (PHP_SAPI === 'cli' || PHP_SAPI === 'phpdbg') {
            return null;
        }

        $host = $_SERVER['HTTP_HOST'] ?? '';
        $host = preg_replace('/:\d+$/', '', (string) $host);
        if ($host === '') {
            return null;
        }

        $mapFile = $app->basePath('config/tenants.php');
        if (! is_file($mapFile)) {
            return null;
        }

        /** @var array{hosts?: array<string, string>} $map */
        $map = require $mapFile;

        foreach ($map['hosts'] ?? [] as $pattern => $envPath) {
            if (! is_string($envPath) || $envPath === '') {
                continue;
            }
            if (Str::is($pattern, $host) && is_readable($envPath)) {
                return $envPath;
            }
        }

        return null;
    }
}
