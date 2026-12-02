<?php

use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\authentications\ResetPasswordController;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\FcmController;
use App\Http\Controllers\Web\ChargerManagementController;
use App\Http\Controllers\Web\ChargingSessionManagementController;
use App\Http\Controllers\Web\ConnectorManagementController;
use App\Http\Controllers\Web\RoleManagementController;
use App\Http\Controllers\Web\StationManagementController;
use App\Http\Controllers\Web\SupportTicketManagementController;
use App\Http\Controllers\Web\UserManagementController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::post('/locale', function (Request $request) {
    $validated = $request->validate([
        'locale' => ['required', 'string', Rule::in(['en', 'ar'])],
    ]);

    $request->session()->put('locale', $validated['locale']);

    return back();
})->name('locale.update');

Route::middleware(['auth', 'AdminOrStaff'])
    ->get('/', [Analytics::class, 'index'])
    ->name('dashboard-analytics');

Route::prefix('/admin/auth')->middleware('guest')->group(function () {
    Route::get('/login', [LoginBasic::class, 'index'])->name('login');
    Route::post('/login', [LoginBasic::class, 'Login'])->name('login.submit');
    Route::get('/register', [RegisterBasic::class, 'index'])->name('register');
    Route::get('/forgot-password', [ForgotPasswordBasic::class, 'index'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordBasic::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'index'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')
    ->post('/fcm/register-token', [FcmController::class, 'storeToken'])
    ->name('fcm.store');

Route::get('/firebase-messaging-config.js', function () {
    $firebaseConfig = [
        'apiKey' => config('services.firebase.web.api_key'),
        'authDomain' => config('services.firebase.web.auth_domain'),
        'projectId' => config('services.firebase.web.project_id'),
        'storageBucket' => config('services.firebase.web.storage_bucket'),
        'messagingSenderId' => config('services.firebase.web.messaging_sender_id'),
        'appId' => config('services.firebase.web.app_id'),
        'measurementId' => config('services.firebase.web.measurement_id'),
    ];

    return response('self.firebaseConfig = '.json_encode($firebaseConfig, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES).';')
        ->header('Content-Type', 'application/javascript; charset=UTF-8')
        ->header('Cache-Control', 'no-store');
})->name('firebase.messaging.config');

Route::prefix('/admin')->middleware(['auth', 'AdminOrStaff'])->group(function () {
    Route::get('/admins', [UserManagementController::class, 'index'])->middleware('permission:users.view')->name('user-management.index');
    Route::post('/admins', [UserManagementController::class, 'store'])->middleware('permission:users.create')->name('user-management.store');
    Route::post('/admins/{id}/roles', [UserManagementController::class, 'updateRoles'])->middleware('permission:users.update')->name('user-management.roles');
    Route::put('/admins/{id}', [UserManagementController::class, 'update'])->middleware('permission:users.update')->name('user-management.update');
    Route::delete('/admins/{id}', [UserManagementController::class, 'destroy'])->middleware('permission:users.delete')->name('user-management.destroy');

    Route::get('/permissions', [RoleManagementController::class, 'index'])->middleware('permission:roles.view')->name('permissions.index');
    Route::get('/roles', [RoleManagementController::class, 'index'])->middleware('permission:roles.view')->name('role-permission.index');
    Route::post('/roles', [RoleManagementController::class, 'store'])->middleware('permission:roles.create')->name('role-permission.store');
    Route::put('/roles/{id}', [RoleManagementController::class, 'update'])->middleware('permission:roles.update')->name('role-permission.update');
    Route::delete('/roles/{id}', [RoleManagementController::class, 'destroy'])->middleware('permission:roles.delete')->name('role-permission.destroy');

    Route::delete('/auth/logout', [LoginBasic::class, 'Logout'])->name('logout');
    Route::get('/profile', [LoginBasic::class, 'currentProfile'])->name('profile');

    Route::get('/tickets', [SupportTicketManagementController::class, 'index'])
        ->middleware('permission:tickets.view')
        ->name('support-tickets.index');
    Route::get('/tickets/{supportTicket}', [SupportTicketManagementController::class, 'show'])
        ->middleware('permission:tickets.view')
        ->name('support-tickets.show');
    Route::middleware(['role:support staff|Super Admin', 'permission:tickets.update'])->group(function () {
        Route::patch('/tickets/{supportTicket}/status', [SupportTicketManagementController::class, 'updateStatus'])
            ->name('support-tickets.status');
        Route::patch('/tickets/{supportTicket}/assign', [SupportTicketManagementController::class, 'assign'])
            ->name('support-tickets.assign');
        Route::post('/tickets/{supportTicket}/replies', [SupportTicketManagementController::class, 'reply'])
            ->name('support-tickets.reply');
    });

    Route::get('/stations', [StationManagementController::class, 'index'])->middleware('permission:stations.view')->name('stations.index');
    Route::post('/stations', [StationManagementController::class, 'store'])->middleware('permission:stations.create')->name('stations.store');
    Route::put('/stations/{station}', [StationManagementController::class, 'update'])->middleware('permission:stations.update')->name('stations.update');
    Route::delete('/stations/{station}', [StationManagementController::class, 'destroy'])->middleware('permission:stations.delete')->name('stations.destroy');

    Route::get('/chargers', [ChargerManagementController::class, 'index'])->middleware('permission:chargers.view')->name('chargers.index');
    Route::post('/chargers/attach', [ChargerManagementController::class, 'attach'])->middleware('permission:chargers.create')->name('chargers.attach');
    Route::put('/chargers/{charger}', [ChargerManagementController::class, 'update'])->middleware('permission:chargers.update')->name('chargers.update');
    Route::patch('/chargers/{charger}/detach', [ChargerManagementController::class, 'detach'])->middleware('permission:chargers.update')->name('chargers.detach');
    Route::patch('/chargers/{charger}/out-of-service', [ChargerManagementController::class, 'markOutOfService'])->middleware('permission:chargers.update')->name('chargers.out-of-service');
    Route::patch('/chargers/{charger}/available', [ChargerManagementController::class, 'markAvailable'])->middleware('permission:chargers.update')->name('chargers.available');
    Route::post('/chargers/{charger}/connectors', [ConnectorManagementController::class, 'store'])->middleware('permission:chargers.create')->name('chargers.connectors.store');
    Route::put('/connectors/{connector}', [ConnectorManagementController::class, 'update'])->middleware('permission:chargers.update')->name('connectors.update');
    Route::patch('/connectors/{connector}/out-of-service', [ConnectorManagementController::class, 'markOutOfService'])->middleware('permission:chargers.update')->name('connectors.out-of-service');
    Route::patch('/connectors/{connector}/available', [ConnectorManagementController::class, 'markAvailable'])->middleware('permission:chargers.update')->name('connectors.available');

    Route::get('/charging-sessions', [ChargingSessionManagementController::class, 'index'])->middleware('permission:sessions.view')->name('charging-sessions.index');
    Route::get('/charging-sessions/{reservation}', [ChargingSessionManagementController::class, 'show'])->middleware('permission:sessions.view')->name('charging-sessions.show');
    Route::post('/charging-sessions/{reservation}/start', [ChargingSessionManagementController::class, 'start'])->middleware('permission:sessions.create')->name('charging-sessions.start');
    Route::post('/charging-sessions/{reservation}/cancel', [ChargingSessionManagementController::class, 'cancel'])->middleware('permission:reservations.update')->name('charging-sessions.cancel');
    Route::post('/charging-sessions/{reservation}/stop', [ChargingSessionManagementController::class, 'stop'])->middleware('permission:sessions.update')->name('charging-sessions.stop');
    Route::post('/charging-sessions/{reservation}/car-left', [ChargingSessionManagementController::class, 'carLeft'])->middleware(['permission:sessions.update', 'permission:payments.create'])->name('charging-sessions.car-left');
});
