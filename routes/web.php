<?php

use App\Http\Controllers\ActionController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\ChecklistItemController;
use App\Http\Controllers\ChecklistSectionController;
use App\Http\Controllers\CompanyProfilesController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\CategoryAccountController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\EmployesController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoicePaidController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\LogBookController;
use App\Http\Controllers\ManufactureController;
use App\Http\Controllers\OilController;
use App\Http\Controllers\PartsRequestController;
use App\Http\Controllers\PayDebtController;
use App\Http\Controllers\PreventiveMaintenanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseOrderPaidController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\SavingController;
use App\Http\Controllers\SparepartTransController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\SupplierAcctController;
use App\Http\Controllers\UnitTypeController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UsedOilController;
use App\Models\Invoice;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->to("login");
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(["roleAkses"])->group(function () {
        Route::resource('/locations', LocationController::class);
        Route::resource("/users", UserController::class);
        Route::resource('/roles', RolesController::class);
        Route::resource('/status-checklist', StatusController::class);
        Route::resource('/actions', ActionController::class);
        route::resource('/unit-type', UnitTypeController::class);
        route::resource('/checklist', ChecklistController::class);
        route::resource('/checklist-sections', ChecklistSectionController::class);
        route::resource('/checklist-items', ChecklistItemController::class);
        Route::resource('/manufactures', ManufactureController::class);
        Route::resource('/units', UnitController::class);
    });

    Route::prefix('api')->group(function () {
        Route::get('/get-role-akses/{id}', [RolesController::class, 'getRoleAkses'])->name(name: 'roles.akses');
    });
});


require __DIR__ . '/auth.php';
