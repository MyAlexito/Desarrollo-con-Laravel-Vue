<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class TenantMigrate extends Command
{
    protected $signature = 'tenants:migrate';
    protected $description = 'Ejecuta migraciones en todas las bases de datos de los tenants';

    public function handle()
    {
        // definir  tenants
        $tenants = [
            'empresa1' => 'empresa1_db',
            'empresa2' => 'empresa2_db',
        ];

        foreach ($tenants as $tenant => $database) {
            $this->info("Migrando tenant: {$tenant} ({$database})");

            Config::set('database.connections.tenant', [
                'driver' => 'mysql',
                'host' => env('DB_HOST', '127.0.0.1'),
                'port' => env('DB_PORT', '3306'),
                'database' => $database,
                'username' => env('DB_USERNAME', 'root'),
                'password' => env('DB_PASSWORD', ''),
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
                'engine' => null,
            ]);

            DB::setDefaultConnection('tenant');

            $this->call('migrate', [
                '--database' => 'tenant',
                '--path' => '/database/migrations',
                '--force' => true,
            ]);
        }

        $this->info('✅ Migraciones ejecutadas en todos los tenants');
    }
}
