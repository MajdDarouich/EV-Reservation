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

Route::middleware('auth')->get('/', [Analytics::class, 'index'])->name('dashboard-analytics');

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
    Route::get('/admins', [UserManagementController::class, 'index'])->name('user-management.index');
    Route::post('/admins', [UserManagementController::class, 'store'])->name('user-management.store');
    Route::post('/admins/{id}/roles', [UserManagementController::class, 'updateRoles'])->name('user-management.roles');
    Route::put('/admins/{id}', [UserManagementController::class, 'update'])->name('user-management.update');
    Route::delete('/admins/{id}', [UserManagementController::class, 'destroy'])->name('user-management.destroy');

    Route::get('/permissions', [RoleManagementController::class, 'index'])->name('permissions.index');
    Route::get('/roles', [RoleManagementController::class, 'index'])->name('role-permission.index');
    Route::post('/roles', [RoleManagementController::class, 'store'])->name('role-permission.store');
    Route::put('/roles/{id}', [RoleManagementController::class, 'update'])->name('role-permission.update');
    Route::delete('/roles/{id}', [RoleManagementController::class, 'destroy'])->name('role-permission.destroy');

    Route::delete('/auth/logout', [LoginBasic::class, 'Logout'])->name('logout');
    Route::get('/profile', [LoginBasic::class, 'currentProfile'])->name('profile');

    Route::get('/stations', [StationManagementController::class, 'index'])->name('stations.index');
    Route::post('/stations', [StationManagementController::class, 'store'])->name('stations.store');
    Route::put('/stations/{station}', [StationManagementController::class, 'update'])->name('stations.update');
    Route::delete('/stations/{station}', [StationManagementController::class, 'destroy'])->name('stations.destroy');

    Route::get('/chargers', [ChargerManagementController::class, 'index'])->name('chargers.index');
    Route::post('/chargers/attach', [ChargerManagementController::class, 'attach'])->name('chargers.attach');
    Route::put('/chargers/{charger}', [ChargerManagementController::class, 'update'])->name('chargers.update');
    Route::patch('/chargers/{charger}/detach', [ChargerManagementController::class, 'detach'])->name('chargers.detach');
    Route::patch('/chargers/{charger}/out-of-service', [ChargerManagementController::class, 'markOutOfService'])->name('chargers.out-of-service');
    Route::patch('/chargers/{charger}/available', [ChargerManagementController::class, 'markAvailable'])->name('chargers.available');
    Route::post('/chargers/{charger}/connectors', [ConnectorManagementController::class, 'store'])->name('chargers.connectors.store');
    Route::put('/connectors/{connector}', [ConnectorManagementController::class, 'update'])->name('connectors.update');
    Route::patch('/connectors/{connector}/out-of-service', [ConnectorManagementController::class, 'markOutOfService'])->name('connectors.out-of-service');
    Route::patch('/connectors/{connector}/available', [ConnectorManagementController::class, 'markAvailable'])->name('connectors.available');

    Route::get('/charging-sessions', [ChargingSessionManagementController::class, 'index'])->name('charging-sessions.index');
    Route::get('/charging-sessions/{reservation}', [ChargingSessionManagementController::class, 'show'])->name('charging-sessions.show');
    Route::post('/charging-sessions/{reservation}/start', [ChargingSessionManagementController::class, 'start'])->name('charging-sessions.start');
    Route::post('/charging-sessions/{reservation}/cancel', [ChargingSessionManagementController::class, 'cancel'])->name('charging-sessions.cancel');
    Route::post('/charging-sessions/{reservation}/stop', [ChargingSessionManagementController::class, 'stop'])->name('charging-sessions.stop');
    Route::post('/charging-sessions/{reservation}/car-left', [ChargingSessionManagementController::class, 'carLeft'])->name('charging-sessions.car-left');
});
