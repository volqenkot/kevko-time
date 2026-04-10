<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class TimeflowCreateTenantCommand extends Command
{
    protected $signature = 'timeflow:create-tenant
        {name : URL-sicherer Slug (z.B. cafe-a)}
        {--skip-db : Keine MySQL-Datenbank/User anlegen}
        {--domain= : Nur Hinweis: Hostname für config/tenants.php ausgeben}';

    protected $description = 'Legt Mandanten-.env unter configs/, optional MySQL-DB/User, Nginx-Snippet.';

    public function handle(): int
    {
        $slug = Str::slug($this->argument('name'), '-');
        if ($slug === '' || ! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
            $this->error('Ungültiger Name: nur Kleinbuchstaben, Zahlen und Bindestriche.');

            return self::FAILURE;
        }

        $configsPath = config('timeflow.configs_path', base_path('configs'));
        File::ensureDirectoryExists($configsPath);

        $envPath = $configsPath.DIRECTORY_SEPARATOR.$slug.'.env';
        if (File::exists($envPath) && ! $this->confirm('Datei existiert bereits. Überschreiben?', false)) {
            return self::FAILURE;
        }

        $stub = base_path('.env.example');
        if (! File::exists($stub)) {
            $this->error('.env.example fehlt.');

            return self::FAILURE;
        }

        $dbName = 'timeflow_'.$slug;
        $dbUser = 'tf_'.$slug;
        $dbPass = Str::password(24);

        $lines = preg_split("/\r\n|\n|\r/", File::get($stub)) ?: [];
        $out = [];
        $appKeySet = false;
        foreach ($lines as $line) {
            if (str_starts_with($line, 'APP_KEY=')) {
                $out[] = 'APP_KEY=base64:'.base64_encode(random_bytes(32));
                $appKeySet = true;

                continue;
            }
            if (str_starts_with($line, 'TENANT_ID=')) {
                $out[] = 'TENANT_ID='.$slug;

                continue;
            }
            if (str_starts_with($line, 'DB_CONNECTION=')) {
                $out[] = 'DB_CONNECTION=mysql';

                continue;
            }
            if (preg_match('/^#?\s*DB_HOST=/', $line)) {
                $out[] = 'DB_HOST='.env('TIMEFLOW_PROVISION_DB_HOST', '127.0.0.1');

                continue;
            }
            if (preg_match('/^#?\s*DB_PORT=/', $line)) {
                $out[] = 'DB_PORT='.env('TIMEFLOW_PROVISION_DB_PORT', '3306');

                continue;
            }
            if (preg_match('/^#?\s*DB_DATABASE=/', $line)) {
                $out[] = 'DB_DATABASE='.$dbName;

                continue;
            }
            if (preg_match('/^#?\s*DB_USERNAME=/', $line)) {
                $out[] = 'DB_USERNAME='.$dbUser;

                continue;
            }
            if (preg_match('/^#?\s*DB_PASSWORD=/', $line)) {
                $out[] = 'DB_PASSWORD='.$this->escapeEnvValue($dbPass);

                continue;
            }
            $out[] = $line;
        }

        if (! $appKeySet) {
            array_unshift($out, 'APP_KEY=base64:'.base64_encode(random_bytes(32)));
        }

        $joined = implode("\n", $out);
        if (! str_contains($joined, 'TENANT_ID=')) {
            $joined = "TENANT_ID={$slug}\n".$joined;
        }

        File::put($envPath, $joined."\n");
        $this->info('Geschrieben: '.$envPath);

        if (! $this->option('skip-db')) {
            $this->provisionMysql($dbName, $dbUser, $dbPass);
        } else {
            $this->warn('Datenbank übersprungen (--skip-db).');
        }

        $domain = $this->option('domain');
        if ($domain) {
            $this->newLine();
            $this->line('Eintrag für config/tenants.php (Hostname → .env):');
            $unixPath = str_replace('\\', '/', $envPath);
            $this->line("    '{$domain}' => '{$unixPath}',");
        }

        $snippetPath = base_path('deploy/generated-nginx-'.$slug.'.conf');
        File::ensureDirectoryExists(dirname($snippetPath));
        $unixPath = str_replace('\\', '/', $envPath);
        File::put($snippetPath, $this->nginxSnippetContent($unixPath));
        $this->info('Nginx-Snippet: '.$snippetPath);

        $this->newLine();
        $this->line('Migration:');
        $this->line('  TIME_FLOW_ENV_FILE='.$unixPath.' php artisan migrate --force');

        $this->newLine();
        $this->line('Symlink (Linux, Beispiel):');
        $this->line('  sudo ln -sf '.$unixPath.' … # siehe deploy/nginx-timeflow-site.conf.example');

        return self::SUCCESS;
    }

    private function escapeEnvValue(string $value): string
    {
        if (preg_match('/[\s#\'"]/', $value)) {
            return '"'.addcslashes($value, '"\\').'"';
        }

        return $value;
    }

    private function provisionMysql(string $dbName, string $dbUser, string $dbPass): void
    {
        $host = env('TIMEFLOW_PROVISION_DB_HOST', '127.0.0.1');
        $port = (int) env('TIMEFLOW_PROVISION_DB_PORT', 3306);
        $rootUser = env('TIMEFLOW_PROVISION_DB_ROOT_USER');
        $rootPass = env('TIMEFLOW_PROVISION_DB_ROOT_PASSWORD');

        if ($rootUser === null || $rootUser === '') {
            $this->warn('TIMEFLOW_PROVISION_DB_ROOT_USER nicht gesetzt — überspringe DB-Anlage.');

            return;
        }

        try {
            $pdo = new \PDO(
                sprintf('mysql:host=%s;port=%d', $host, $port),
                $rootUser,
                $rootPass !== null && $rootPass !== '' ? $rootPass : '',
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
            );
            $pdo->exec('CREATE DATABASE IF NOT EXISTS `'.str_replace('`', '``', $dbName).'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $u = str_replace(['\\', "'"], ['\\\\', "\\'"], $dbUser);
            try {
                $pdo->exec("CREATE USER '{$u}'@'%' IDENTIFIED BY ".$pdo->quote($dbPass));
            } catch (\PDOException $e) {
                if (! str_contains($e->getMessage(), '1396') && ! str_contains($e->getMessage(), '1007')) {
                    throw $e;
                }
                $pdo->exec("ALTER USER '{$u}'@'%' IDENTIFIED BY ".$pdo->quote($dbPass));
            }
            $pdo->exec(sprintf(
                "GRANT ALL PRIVILEGES ON `%s`.* TO '%s'@'%%'",
                str_replace('`', '``', $dbName),
                $u
            ));
            $pdo->exec('FLUSH PRIVILEGES');
            $this->info('MySQL: Datenbank und User angelegt.');
        } catch (\Throwable $e) {
            $this->error('MySQL: '.$e->getMessage());
            $this->warn('Bitte DB manuell anlegen oder --skip-db nutzen.');
        }
    }

    private function nginxSnippetContent(string $unixEnvPath): string
    {
        return <<<NGINX
# TimeFlow — fastcgi_param in passenden server { }-Block einfügen
# Vollständiges Beispiel: deploy/nginx-timeflow-site.conf.example

    fastcgi_param TIME_FLOW_ENV_FILE {$unixEnvPath};

NGINX;
    }
}
