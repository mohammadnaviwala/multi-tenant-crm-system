<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\TenantController as AdminTenantController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Manager\LeadAssignmentController;
use App\Http\Controllers\Manager\TeamController;
use App\Http\Controllers\Manager\ReportController as ManagerReportController;
use App\Http\Controllers\Sales\DashboardController as SalesDashboardController;
use App\Http\Controllers\Sales\LeadController;
use App\Http\Controllers\Sales\DealController;
use App\Http\Controllers\Sales\ActivityController;
use App\Http\Controllers\Sales\FollowUpController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $role = optional(Auth::user()->role)->slug;

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'manager' => redirect()->route('manager.dashboard'),
        default => redirect()->route('sales.dashboard'),
    };
});

// Guest routes
// Route::middleware('guest')->group(function () {
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
// });

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Admin routes
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', AdminUserController::class);
        Route::post('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::resource('roles', AdminRoleController::class);
        Route::resource('tenants', AdminTenantController::class);
        Route::post('tenants/{tenant}/toggle-status', [AdminTenantController::class, 'toggleStatus'])->name('tenants.toggle-status');
        Route::get('reports', [AdminReportController::class, 'index'])->name('reports');
    });

    // Manager routes
    Route::prefix('manager')->name('manager.')->middleware('manager')->group(function () {
        Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/lead-assignments', [LeadAssignmentController::class, 'index'])->name('lead-assignments.index');
        Route::post('/lead-assignments/{id}/assign', [LeadAssignmentController::class, 'assign'])->name('lead-assignments.assign');
        Route::post('/lead-assignments/bulk-assign', [LeadAssignmentController::class, 'bulkAssign'])->name('lead-assignments.bulk-assign');
        Route::post('/lead-assignments/{id}/reassign', [LeadAssignmentController::class, 'reassign'])->name('lead-assignments.reassign');
        Route::post('/lead-assignments/auto-assign', [LeadAssignmentController::class, 'autoAssign'])->name('lead-assignments.auto-assign');
        Route::resource('team', TeamController::class);
        Route::get('/reports', [ManagerReportController::class, 'index'])->name('reports');
        Route::get('/reports/team-performance', [ManagerReportController::class, 'teamPerformance'])->name('reports.team-performance');
    });

    // Sales routes
    Route::prefix('sales')->name('sales.')->middleware('sales')->group(function () {
        Route::get('/dashboard', [SalesDashboardController::class, 'index'])->name('dashboard');
        Route::resource('leads', LeadController::class);
        Route::post('leads/{lead}/convert-to-deal', [LeadController::class, 'convertToDeal'])->name('leads.convert-to-deal');
        Route::post('leads/{lead}/update-status', [LeadController::class, 'updateStatus'])->name('leads.update-status');
        Route::resource('deals', DealController::class);
        Route::post('deals/{deal}/update-stage', [DealController::class, 'updateStage'])->name('deals.update-stage');
        Route::resource('activities', ActivityController::class);
        Route::post('activities/{activity}/complete', [ActivityController::class, 'complete'])->name('activities.complete');
        Route::resource('followups', FollowUpController::class);
        Route::post('followups/{followUp}/complete', [FollowUpController::class, 'complete'])->name('followups.complete');
    });
});


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
