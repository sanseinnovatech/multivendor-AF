<?php

// app/Console/Commands/TenantCreate.php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Tenant;
use Illuminate\Support\Str;

class TenantCreate extends Command
{
    protected $signature = 'tenant:create {code} {name?}
        {--db_host=127.0.0.1} {--db_port=3306} {--db_database=} {--db_username=root} {--db_password=}';
    protected $description = 'Create tenant DB + registry row';

    public function handle()
    {
        $code = strtolower($this->argument('code'));
        $name = $this->argument('name') ?? Str::title($code);
        $db   = $this->option('db_database') ?: "{$code}_db";

        // buat DB (butuh privilege CREATE)
        DB::statement("CREATE DATABASE IF NOT EXISTS `{$db}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        Tenant::create([
            'code'=>$code,'name'=>$name,
            'db_host'=>$this->option('db_host'),'db_port'=>$this->option('db_port'),
            'db_database'=>$db,'db_username'=>$this->option('db_username'),'db_password'=>$this->option('db_password'),
            'is_active'=>true
        ]);

        $this->call('tenants:migrate', ['--tenant'=>$code, '--seed'=>true]);
        $this->info("Tenant {$code} siap: DB {$db}");
    }
}
