<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Throwable;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::orderBy('name')->paginate(15);
        return view('central.tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('central.tenants.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code'        => ['required','string','max:50','regex:/^[a-z0-9\-]+$/','unique:tenants,code'],
            'name'        => ['required','string','max:100'],
            'db_host'     => ['required','string','max:100'],
            'db_port'     => ['required','integer'],
            'db_database' => ['required','string','max:100'],
            'db_username' => ['required','string','max:100'],
            'db_password' => ['nullable','string','max:255'],
            'is_active'   => ['sometimes','boolean'],
        ], [
            'code.regex' => 'Kode hanya boleh huruf kecil, angka, dan tanda minus (-).',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        DB::beginTransaction();
        try {
            $tenant = Tenant::create($data);

            $this->assertServerCredential(
                $tenant->db_host,
                (int) $tenant->db_port,
                $tenant->db_username,
                $tenant->db_password
            );

            $this->createDatabaseForTenant($tenant);
            $this->assertTenantConnection($tenant);

            $this->migrateAndSeedTenant($tenant);

            DB::commit();
            return redirect()
                ->route('central.tenants.index')
                ->with('success', "Tenant {$tenant->code} berhasil dibuat. Database & migrasi selesai.");
        } catch (Throwable $e) {
            DB::rollBack();

            try {
                $this->dropDatabaseIfExists(
                    $data['db_host'],
                    (int) $data['db_port'],
                    $data['db_username'],
                    $data['db_password'] ?? null,
                    $data['db_database']
                );
            } catch (Throwable $dropEx) {
                Log::warning('Drop tenant DB gagal saat rollback: ' . $dropEx->getMessage());
            }

            $msg = $e->getMessage();
            if (app()->bound('artisan.last_output')) {
                $msg .= "\n\n" . app('artisan.last_output');
            }

            return back()
                ->withErrors(['code' => "Gagal membuat tenant:\n" . $msg])
                ->withInput();
        }
    }

    public function edit(Tenant $tenant)
    {
        return view('central.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $data = $request->validate([
            'code'        => ['required','string','max:50','regex:/^[a-z0-9\-]+$/',"unique:tenants,code,{$tenant->id}"],
            'name'        => ['required','string','max:100'],
            'db_host'     => ['required','string','max:100'],
            'db_port'     => ['required','integer'],
            'db_database' => ['required','string','max:100'],
            'db_username' => ['required','string','max:100'],
            'db_password' => ['nullable','string','max:255'],
            'is_active'   => ['sometimes','boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        if (!isset($data['db_password']) || $data['db_password'] === '') {
            unset($data['db_password']);
        }

        $tenant->update($data);

        return redirect()->route('central.tenants.index')->with('success', 'Tenant diperbarui.');
    }

    public function destroy(Tenant $tenant)
    {

        $host = $tenant->db_host;
        $port = (int) $tenant->db_port;
        $user = $tenant->db_username;
        $pass = $tenant->db_password ?? null;
        $db   = $tenant->db_database;

        DB::beginTransaction();
        try {
            $tenant->delete();

            $this->safeDropTenantDatabase($host, $port, $user, $pass, $db);

            DB::commit();
            return redirect()->route('central.tenants.index')
                ->with('success', "Tenant & database '{$db}' berhasil dihapus.");
        } catch (Throwable $e) {
            DB::rollBack();

            try {
                $this->safeDropTenantDatabase($host, $port, $user, $pass, $db);
            } catch (Throwable $dropEx) {
                Log::warning("Gagal drop DB tenant saat destroy rollback: {$dropEx->getMessage()}");
            }

            return back()->withErrors([
                'code' => "Gagal menghapus tenant:\n".$e->getMessage()
            ]);
        }
    }

    protected function assertServerCredential(string $host, int $port, string $user, ?string $pass): void
    {
        $conn = 'tenant_cred_check';
        Config::set("database.connections.$conn", [
            'driver'   => 'mysql',
            'host'     => $host,
            'port'     => $port,
            'database' => null,
            'username' => $user,
            'password' => $pass,
            'charset'  => 'utf8mb4',
            'collation'=> 'utf8mb4_unicode_ci',
            'prefix'   => '',
            'strict'   => false,
        ]);
        DB::purge($conn);
        DB::connection($conn)->getPdo();
    }

    protected function bootTenantConnection(\App\Models\Tenant $tenant): void
    {
        Config::set('database.connections.tenant', [
            'driver'   => 'mysql',
            'host'     => $tenant->db_host,
            'port'     => $tenant->db_port,
            'database' => $tenant->db_database,
            'username' => $tenant->db_username,
            'password' => $tenant->db_password,
            'charset'  => 'utf8mb4',
            'collation'=> 'utf8mb4_unicode_ci',
            'prefix'   => '',
            'strict'   => false,
        ]);

        DB::purge('tenant');
        DB::reconnect('tenant');
        DB::connection('tenant')->getPdo();
    }

    protected function createDatabaseForTenant(Tenant $tenant, string $charset = 'utf8mb4', string $collation = 'utf8mb4_unicode_ci'): void
    {
        $conn = 'tenant_bootstrap';

        Config::set("database.connections.$conn", [
            'driver'   => 'mysql',
            'host'     => $tenant->db_host,
            'port'     => $tenant->db_port,
            'database' => null,
            'username' => $tenant->db_username,
            'password' => $tenant->db_password,
            'charset'  => $charset,
            'collation'=> $collation,
            'prefix'   => '',
            'strict'   => false,
        ]);
        DB::purge($conn);

        $dbname = str_replace('`', '', $tenant->db_database);
        DB::connection($conn)->statement("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET {$charset} COLLATE {$collation}");
    }

    protected function assertTenantConnection(Tenant $tenant): void
    {
        Config::set('database.connections.tenant', [
            'driver'   => 'mysql',
            'host'     => $tenant->db_host,
            'port'     => $tenant->db_port,
            'database' => $tenant->db_database,
            'username' => $tenant->db_username,
            'password' => $tenant->db_password,
            'charset'  => 'utf8mb4',
            'collation'=> 'utf8mb4_unicode_ci',
            'prefix'   => '',
            'strict'   => false,
        ]);
        DB::purge('tenant');
        DB::connection('tenant')->getPdo();
    }

    protected function callArtisanSafely(string $command, array $params = []): int
    {
        if (!app()->bound('artisan.last_output')) {
            app()->instance('artisan.last_output', '');
        }

        $remember = function () {
            app()->instance('artisan.last_output', Artisan::output() ?: '');
        };

        try {
            $exit = Artisan::call($command, $params);
            $remember();
            return $exit;
        } catch (\InvalidArgumentException $e) {
            if (str_contains($e->getMessage(), '--force') && array_key_exists('--force', $params)) {
                unset($params['--force']);
                $exit = Artisan::call($command, $params);
                $remember();
                return $exit;
            }
            $remember();
            throw $e;
        }
    }

    protected function migrateAndSeedTenant(\App\Models\Tenant $tenant): void
    {
        $this->bootTenantConnection($tenant);

        $tenantMigrationsPath = base_path('database/migrations/tenant');
        if (File::isDirectory($tenantMigrationsPath)) {
            $this->callArtisanSafely('migrate', [
                '--database' => 'tenant',
                '--path'     => 'database/migrations/tenant',
                '--force'    => true,
            ]);
        } else {
            $this->callArtisanSafely('migrate', [
                '--database' => 'tenant',
                '--force'    => true,
            ]);
        }

        $prevDefault = config('database.default');
        Config::set('database.default', 'tenant');
        DB::purge('tenant');
        DB::reconnect('tenant');

        try {
            $seederClass = \Database\Seeders\TenantDatabaseSeeder::class;

            if (!class_exists($seederClass)) {
                throw new \RuntimeException("Seeder class '{$seederClass}' tidak ditemukan. Pastikan file ada di database/seeders/TenantDatabaseSeeder.php dan namespace-nya '\\Database\\Seeders'.");
            }

            $seeder = app($seederClass);
            if (method_exists($seeder, 'setContainer')) {
                $seeder->setContainer(app());
            }
            $seeder->run();
        } finally {
            Config::set('database.default', $prevDefault);
            DB::disconnect('tenant');
        }
    }

    protected function safeDropTenantDatabase(string $host, int $port, string $user, ?string $pass, string $db): void
    {
        $centralName = config('database.connections.mysql.database') ?? null;

        if ($centralName && $db === $centralName) {
            throw new \RuntimeException("Aksi dibatalkan: nama DB tenant sama dengan DB central ('{$centralName}').");
        }

        $dbname = trim((string)$db);
        if ($dbname === '' || $dbname === 'mysql' || $dbname === 'information_schema' || $dbname === 'performance_schema' || $dbname === 'sys') {
            throw new \RuntimeException("Aksi dibatalkan: nama DB tidak valid untuk drop ('{$dbname}').");
        }

        $this->dropDatabaseIfExists($host, $port, $user, $pass, $dbname);
        Log::info("Tenant DB '{$dbname}' berhasil di-drop.");
    }

    protected function dropDatabaseIfExists(string $host, int $port, string $user, ?string $pass, string $db): void
    {
        $conn = 'tenant_drop';
        Config::set("database.connections.$conn", [
            'driver'   => 'mysql',
            'host'     => $host,
            'port'     => $port,
            'database' => null,
            'username' => $user,
            'password' => $pass,
            'charset'  => 'utf8mb4',
            'collation'=> 'utf8mb4_unicode_ci',
            'prefix'   => '',
            'strict'   => false,
        ]);
        DB::purge($conn);
        $dbname = str_replace('`', '', $db);
        DB::connection($conn)->statement("DROP DATABASE IF EXISTS `{$dbname}`");
    }
}
