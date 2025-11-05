<?php

use Illuminate\Support\Facades\Route;

/* ===== Controllers ===== */
use App\Http\Controllers\VendorLoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\LocationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApproveController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ActionController;
use App\Http\Controllers\UnitTypeController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\ManufactureController;

use App\Http\Controllers\SwpController;
use App\Http\Controllers\StbmController;

use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\ChecklistSectionController;
use App\Http\Controllers\ChecklistItemController;

use App\Http\Controllers\DailyController;
use App\Http\Controllers\MonthlyController;

/* =======================
|  ROOT → central login
|  ======================= */
Route::get('/', fn () => redirect()->route('central.login'));

/* =======================
|  LOGIN SELECTOR (public)
|  ======================= */
Route::get('login',  [VendorLoginController::class, 'index'])->name('login.selector');
Route::post('login', [VendorLoginController::class, 'redirectToVendor'])->name('login.selector.post');

/* =======================
|  CENTRAL AREA
|  ======================= */
Route::prefix('central')->name('central.')->group(function () {

    /* ---- Guest (central) ---- */
    Route::middleware('guest:central')->group(function () {
        Route::get('login',  [\App\Http\Controllers\Central\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [\App\Http\Controllers\Central\AuthController::class, 'login'])->name('login.post');

        Route::get('forgot-password',  [\App\Http\Controllers\Central\PasswordResetLinkController::class, 'create'])->name('password.request');
        Route::post('forgot-password', [\App\Http\Controllers\Central\PasswordResetLinkController::class, 'store'])->name('password.email');

        Route::get('reset-password/{token}', [\App\Http\Controllers\Central\NewPasswordController::class, 'create'])->name('password.reset');
        Route::post('reset-password',       [\App\Http\Controllers\Central\NewPasswordController::class, 'store'])->name('password.update');
    });

    /* ---- Authenticated (central) ---- */
    Route::middleware('auth:central')->group(function () {
        Route::get('dashboard', fn () => view('central.dashboard'))->name('dashboard');

        Route::resource('tenants', \App\Http\Controllers\Central\TenantController::class)->names('tenants');
        Route::resource('users',   \App\Http\Controllers\Central\UserController::class)->names('users');
        Route::resource('roles',   \App\Http\Controllers\Central\RoleController::class)->names('roles');

        Route::post('logout', [\App\Http\Controllers\Central\AuthController::class, 'logout'])->name('logout');
    });
});

/* =======================
|  TENANT / MULTI-VENDOR
|  ======================= */
Route::prefix('{vendor}')
    ->middleware(['tenant']) // resolver tenant: set DB tenant, URL::defaults(['vendor'=>...]), cookie per tenant
    ->group(function () {

        // ==== Auth tenant (Breeze/Fortify dsb.) ====
        require __DIR__ . '/auth.php';

        /* ---- Dashboard & me ---- */
        Route::get('dashboard', [DashboardController::class, 'index'])
            ->middleware(['auth:web'])     // ⬅️ pakai guard tenant
            ->name('tenant.dashboard');    // ⬅️ nama unik

        Route::get('me', function () {
            return response()->json([
                'auth'       => auth()->check(),
                'user'       => auth()->user(),
                'session_id' => session()->getId(),
            ]);
        })->middleware('auth:web')->name('me');

        /* ---- Protected tenant area ---- */
        Route::middleware(['auth:web'])->group(function () {

            /* ===== Profile ===== */
            Route::get('profile',   [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('profile',[ProfileController::class, 'destroy'])->name('profile.destroy');

            // ZIP PDF berdasarkan filter
            Route::post('daily-report/download-all', [DailyController::class, 'downloadAll'])
                ->name('daily-report.downloadAll');

            /* ===== Role-based protected area ===== */
            Route::middleware(['roleAkses'])->group(function () {

                // (Opsional) constraint numerik
                Route::pattern('daily_report', '[0-9]+');
                Route::pattern('unit',         '[0-9]+');

                /* ===== Master & Setup ===== */
                Route::resource('locations',        LocationController::class);
                Route::resource('users',            UserController::class);
                Route::resource('aprrove',          ApproveController::class);
                Route::resource('roles',            RolesController::class);
                Route::resource('status-checklist', StatusController::class);
                Route::resource('shift',            ShiftController::class);
                Route::resource('actions',          ActionController::class);
                Route::resource('unit-type',        UnitTypeController::class);
                Route::resource('units',            UnitController::class);
                Route::resource('manufactures',     ManufactureController::class);

                /* ===== STBM & SWP ===== */
                Route::resource('swp',  SwpController::class);
                Route::resource('stbm', StbmController::class)->except(['create','edit']);
                Route::get('stbm/pdf/{id}', [StbmController::class, 'donwloadPdf'])->name('stbm.pdf');

                /* ===== Checklist Master ===== */
                Route::resource('checklist',          ChecklistController::class);
                Route::resource('checklist-sections', ChecklistSectionController::class);
                Route::resource('checklist-items',    ChecklistItemController::class);

                /* ===== DAILY REPORT (custom first) ===== */
                Route::get('daily-report/forms-by-unit/{unit}', [DailyController::class, 'formsByUnit'])
                    ->name('daily-report.formsByUnit');

                // Resource (setelah custom di atas)
                Route::resource('daily-report', DailyController::class);

                /* ===== MONTHLY REPORT ===== */
                Route::resource('monthly-report', MonthlyController::class)
                      ->except(['store','update','show','destroy','create']);

                Route::get(
                    'monthly/{untId}/{month}/{year}/{shift}/pdf',
                    [MonthlyController::class, 'generatePdf']
                )->name('monthly.pdf');

                /* ===== (Opsional) API role akses ===== */
                Route::prefix('api')->group(function () {
                    Route::get('get-role-akses/{id}', [RolesController::class, 'getRoleAkses'])
                        ->whereNumber('id')
                        ->name('roles.akses');
                });
            });

            /* ===== Tambahan: get form by unit (legacy) ===== */
            Route::get('get-form-by-unit/{id}', [DailyController::class, 'formsByUnit'])
                ->whereNumber('id')
                ->name('get-form-by-type-unit');
        });
    });
