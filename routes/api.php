<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\SubscriptionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public API routes
Route::prefix('v1')->group(function () {
    // Authentication routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    
    // Public property routes
    Route::get('/properties', [PropertyController::class, 'index']);
    Route::get('/properties/featured', [PropertyController::class, 'featured']);
    Route::get('/properties/latest', [PropertyController::class, 'latest']);
    Route::get('/properties/{property}', [PropertyController::class, 'show']);
    Route::get('/properties/stats', [PropertyController::class, 'stats']);
    
    // Public subscription routes
    Route::get('/subscriptions/plans', [SubscriptionController::class, 'plans']);
    
    // Ad tracking routes
    Route::post('/ads/{ad}/view', function ($ad) {
        $ad = \App\Models\Ad::findOrFail($ad);
        $ad->incrementViewCount();
        return response()->json(['success' => true]);
    });
    
    Route::post('/ads/{ad}/click', function ($ad) {
        $ad = \App\Models\Ad::findOrFail($ad);
        $ad->incrementClickCount();
        return response()->json(['success' => true]);
    });
});

// Protected API routes
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    // User routes
    Route::get('/user', [AuthController::class, 'profile']);
    Route::put('/user', [AuthController::class, 'updateProfile']);
    Route::post('/user/change-password', [AuthController::class, 'changePassword']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Property routes
    Route::post('/properties/{property}/favorite', [PropertyController::class, 'toggleFavorite']);
    Route::get('/favorites', [PropertyController::class, 'favorites']);
    
    // Subscription routes
    Route::get('/subscriptions/current', [SubscriptionController::class, 'current']);
    Route::get('/subscriptions/history', [SubscriptionController::class, 'history']);
    Route::post('/subscriptions', [SubscriptionController::class, 'subscribe']);
    Route::post('/subscriptions/cancel', [SubscriptionController::class, 'cancel']);
    Route::get('/payments', [SubscriptionController::class, 'payments']);
    
    // Notification routes
    Route::get('/notifications/unread-count', function () {
        $count = auth()->user()->unreadNotifications()->count();
        return response()->json(['success' => true, 'count' => $count]);
    });
    
    Route::get('/notifications', function () {
        $notifications = auth()->user()->notifications()->latest()->take(10)->get();
        return response()->json(['success' => true, 'notifications' => $notifications]);
    });
    
    Route::post('/notifications/{notification}/read', function ($notification) {
        $notification = auth()->user()->notifications()->findOrFail($notification);
        $notification->markAsRead();
        return response()->json(['success' => true]);
    });
    
    Route::post('/notifications/mark-all-read', function () {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    });
});
