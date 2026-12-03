<?php

use App\Http\Controllers\Api\AuthenticationController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\ForgotPasswordController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\StationController;
use App\Http\Controllers\Api\StripeController;
use App\Http\Controllers\Api\SupportTicketController;
use App\Http\Controllers\Api\VehicleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::middleware('guest:api')->group(function () {
    Route::post('/register', [AuthenticationController::class, 'register']);
    Route::post('/resend-otp', [AuthenticationController::class, 'resendOtp']);
    Route::post('/verify-otp', [AuthenticationController::class, 'verifyOtp']);
    Route::post('/login', [AuthenticationController::class, 'login']);
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink']);
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword']);
});
Route::post('/stripe/webhook', [StripeController::class, 'handle']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthenticationController::class, 'logout']);
    Route::get('/profile', [ProfileController::class, 'getProfile']);
    Route::patch('/profile', [ProfileController::class, 'updateProfile']);
    Route::delete('/profile', [ProfileController::class, 'deleteAccount']);
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread', [NotificationController::class, 'unread']);
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllRead']);
    Route::patch('/notifications/{notificationId}/read', [NotificationController::class, 'markRead']);
    Route::get('/stations', [StationController::class, 'index']);
    Route::get('/stations/search', [StationController::class, 'searchByAddress']);
    Route::get('/support-tickets', [SupportTicketController::class, 'index']);
    Route::post('/support-tickets', [SupportTicketController::class, 'store']);
    Route::get('/support-tickets/{supportTicket}', [SupportTicketController::class, 'show'])->whereNumber('supportTicket');
    Route::post('/support-tickets/{supportTicket}/replies', [SupportTicketController::class, 'reply'])->whereNumber('supportTicket');
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites/stations', [FavoriteController::class, 'storeStation']);
    Route::delete('/favorites/stations', [FavoriteController::class, 'removeStation']);
    Route::post('/favorites/chargers', [FavoriteController::class, 'storeCharger']);
    Route::delete('/favorites/chargers', [FavoriteController::class, 'removeCharger']);
    Route::get('/vehicles', [VehicleController::class, 'index']);
    Route::post('/vehicles/attach', [VehicleController::class, 'attach']);
    Route::post('/vehicles/detach', [VehicleController::class, 'detach']);
    Route::post('/vehicles/make-default', [VehicleController::class, 'makeDefault']);
    Route::post('/vehicles/remove-default', [VehicleController::class, 'removeDefault']);
    Route::get('/reservations', [ReservationController::class, 'index']);
    Route::post('/reservations/choose-charger', [ReservationController::class, 'chooseCharger']);
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::post('/reservations/{reservationId}/cancel', [ReservationController::class, 'cancel'])
        ->whereNumber('reservationId');
    Route::post('/stripe/payment-intent', [StripeController::class, 'createPaymentIntent']);
    Route::get('/wallet', [StripeController::class, 'checkWallet'])->name('wallet.check');
    Route::get('/stripe/payments/{paymentId}', [StripeController::class, 'showPayment'])
        ->whereNumber('paymentId');
});
