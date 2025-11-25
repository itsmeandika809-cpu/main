<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/admin/login', [AuthController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin']);
Route::get('/cashier/login', [AuthController::class, 'showCashierLoginForm'])->name('cashier.login');
Route::post('/cashier/login', [AuthController::class, 'cashierLogin']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Redirect based on role
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $role = $user->role ?? 'cashier';
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('cashier.dashboard');
    })->name('dashboard');
    
    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        
        Route::get('/', function () {
            return view('admin.index');
        })->name('index');
        
        // Products Management
        Route::resource('products', ProductController::class);
        
        // Categories Management
        Route::resource('categories', CategoryController::class);
        
        // Users Management
        Route::resource('users', UserController::class);
        
        // Customers Management
        Route::resource('customers', CustomerController::class);
        Route::get('/customers/search', [CustomerController::class, 'search'])->name('customers.search');
        
        // Sales Management
        Route::get('/sales', [SaleController::class, 'adminIndex'])->name('sales.index');
        Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
        
        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        
        // Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/settings/create', [SettingController::class, 'create'])->name('settings.create');
        Route::post('/settings/store', [SettingController::class, 'store'])->name('settings.store');
        Route::delete('/settings/{setting}', [SettingController::class, 'destroy'])->name('settings.destroy');
        
        // Backup
        Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
        Route::post('/backup/create', [BackupController::class, 'create'])->name('backup.create');
        Route::get('/backup/download/{filename}', [BackupController::class, 'download'])->name('backup.download');
        Route::delete('/backup/{filename}', [BackupController::class, 'destroy'])->name('backup.destroy');
        Route::post('/backup/restore/{filename}', [BackupController::class, 'restore'])->name('backup.restore');
    });
    
    // Cashier Routes
    Route::prefix('cashier')->name('cashier.')->middleware('role:cashier')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'cashierDashboard'])->name('dashboard');
        
        // Products for Cashier (read-only)
        Route::get('/products', [ProductController::class, 'cashierIndex'])->name('products.index');
        
        // Sales/Transactions
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
        Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
        Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
        Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
        Route::get('/sales/{sale}/print', [SaleController::class, 'print'])->name('sales.print');
    });
    
    Route::get('/', function () {
        $user = Auth::user();
        $role = $user->role ?? 'cashier';
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('cashier.dashboard');
    });
});
