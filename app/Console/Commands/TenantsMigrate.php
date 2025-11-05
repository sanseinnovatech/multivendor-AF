<?php

// app/Console/Commands/TenantsMigrate.php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Artisan;
use App\Models\Tenant;
use DB;

class TenantsMigrate extends Command
{
    protected $signature = 'tenants:migrate {--tenant=} {--seed}';
    protected $description = 'Run migrations for tenant DBs';

    public function handle()
    {
        $q = Tenant::where('is_active', true);
        if ($one = $this->option('tenant')) $q->where('code',$one);
        $tenants = $q->get();

        foreach ($tenants as $t) {
            $this->line("→ Migrating [{$t->code}]");
            Config::set('database.connections.tenant', [
                'driver'=>'mysql','host'=>$t->db_host,'port'=>$t->db_port,
                'database'=>$t->db_database,'username'=>$t->db_username,'password'=>$t->db_password,
                'charset'=>'utf8mb4','collation'=>'utf8mb4_unicode_ci',
            ]);
            DB::purge('tenant');

            Artisan::call('migrate', [
                '--database'=>'tenant',
                '--path'=>'database/migrations/tenant',
                '--force'=>true,
            ]);
            if ($this->option('seed')) {
                Artisan::call('db:seed', [
                    '--database'=>'tenant',
                    '--class'=>'TenantDatabaseSeeder',
                    '--force'=>true,
                ]);
            }
            $this->info(trim(Artisan::output()));
        }
        return self::SUCCESS;
    }
}
