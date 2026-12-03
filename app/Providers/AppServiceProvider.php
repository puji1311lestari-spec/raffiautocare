<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (config('database.default') === 'sqlite') {
            $defaultPath = database_path('database.sqlite');

            // Jika folder /app/database read-only di server Wasmer, gunakan /tmp/database.sqlite
            if (!is_writable(dirname($defaultPath))) {
                $tmpPath = '/tmp/database.sqlite';

                if (!file_exists($tmpPath)) {
                    if (file_exists($defaultPath)) {
                        @copy($defaultPath, $tmpPath);
                    } else {
                        @touch($tmpPath);
                    }
                }

                Config::set('database.connections.sqlite.database', $tmpPath);
            }
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('database.default') === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');

            if ($dbPath && $dbPath !== ':memory:' && !file_exists($dbPath)) {
                @touch($dbPath);
            }

            try {
                DB::purge('sqlite');
                if (!Schema::hasTable('users')) {
                    Artisan::call('migrate', ['--force' => true]);
                }
                if (User::count() === 0) {
                    Artisan::call('db:seed', ['--force' => true]);
                }
            } catch (\Throwable $e) {
                // Abaikan saat proses build awal
            }
        }
    }
}