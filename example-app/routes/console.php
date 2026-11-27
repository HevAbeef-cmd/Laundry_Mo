<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('db:switch {driver : The database driver to use (sqlite or pgsql)}', function (string $driver) {
    $driver = strtolower(trim($driver));
    if (!in_array($driver, ['sqlite', 'pgsql'], true)) {
        $this->error("Invalid driver '{$driver}'. Use 'sqlite' or 'pgsql'.");
        return 1;
    }

    $envPath = base_path('.env');
    if (!file_exists($envPath)) {
        $this->error('.env file not found.');
        return 1;
    }

    $content = file_get_contents($envPath);
    $pgKeys = ['DB_URL', 'DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD', 'DB_SSLMODE'];

    // Update DB_CONNECTION
    $content = preg_replace('/^#?\s*DB_CONNECTION=.*$/m', "DB_CONNECTION={$driver}", $content);

    foreach ($pgKeys as $key) {
        if ($driver === 'sqlite') {
            // Comment out PostgreSQL keys so SQLite defaults to database/database.sqlite
            $content = preg_replace("/^{$key}=/m", "# {$key}=", $content);
        } else {
            // Uncomment PostgreSQL keys
            $content = preg_replace("/^#\s*{$key}=/m", "{$key}=", $content);
        }
    }

    file_put_contents($envPath, $content);
    Artisan::call('optimize:clear');

    $this->info("Switched database to [{$driver}] and cleared cached config/views.");
    if ($driver === 'sqlite') {
        $this->line('Using local file: database/database.sqlite');
    } else {
        $this->line('Using remote PostgreSQL: db.prisma.io');
    }

    return 0;
})->purpose('Switch .env between local SQLite and remote PostgreSQL');
