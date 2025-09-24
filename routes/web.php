<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/welcome', function () {
    return redirect()->route('home');
});
Route::get('/search', [PropertyController::class, 'search'])->name('search');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');


// Test routes
Route::get('/test-auth', [App\Http\Controllers\TestController::class, 'checkAuth'])->name('test.auth');
Route::get('/test-property-creation', [App\Http\Controllers\TestController::class, 'testPropertyCreation'])->name('test.property.creation');

// Test property creation route (bypasses middleware)
Route::get('/test-create-property', function() {
    if (!Auth::check()) {
        return 'Not logged in';
    }
    
    $user = Auth::user();
    return view('properties.create', ['test_mode' => true]);
})->name('test.create.property');

// Debug route to test property creation
Route::get('/debug-property-creation', function() {
    if (!Auth::check()) {
        return response()->json(['error' => 'Not authenticated']);
    }
    
    $user = Auth::user();
    
    try {
        $canCreate = $user->can('create', \App\Models\Property::class);
        
        return response()->json([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'user_role' => $user->role,
            'is_owner' => $user->isOwner(),
            'is_admin' => $user->isAdmin(),
            'can_create_property' => $canCreate,
            'routes_available' => [
                'properties.create' => route('properties.create'),
                'test.create.property' => route('test.create.property')
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);
    }
})->name('debug.property.creation');

// Property routes (specific routes must come before parameterized routes)
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');

// Authentication routes
require __DIR__.'/auth.php';

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/properties', [DashboardController::class, 'properties'])->name('dashboard.properties');
    Route::get('/dashboard/favorites', [DashboardController::class, 'favorites'])->name('dashboard.favorites');
    Route::get('/dashboard/messages', [DashboardController::class, 'messages'])->name('dashboard.messages');
    Route::get('/dashboard/payments', [DashboardController::class, 'payments'])->name('dashboard.payments');
    Route::get('/dashboard/subscriptions', [DashboardController::class, 'subscriptions'])->name('dashboard.subscriptions');
    
    // Ad management routes (Admin only)
    Route::get('/dashboard/ads', [DashboardController::class, 'ads'])->name('dashboard.ads');
    Route::get('/dashboard/ads/create', [DashboardController::class, 'createAd'])->name('dashboard.ads.create');
    Route::post('/dashboard/ads', [DashboardController::class, 'storeAd'])->name('dashboard.ads.store');
    Route::get('/dashboard/ads/{ad}/edit', [DashboardController::class, 'editAd'])->name('dashboard.ads.edit');
    Route::put('/dashboard/ads/{ad}', [DashboardController::class, 'updateAd'])->name('dashboard.ads.update');
    Route::delete('/dashboard/ads/{ad}', [DashboardController::class, 'deleteAd'])->name('dashboard.ads.delete');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Property management (owner/admin only) - routes moved to public section to avoid conflicts
    
    Route::middleware('can:update,property')->group(function () {
        Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
        Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
        Route::delete('/properties/{property}/images/{image}', [PropertyController::class, 'deleteImage'])->name('properties.delete-image');
        Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');
    });
    
    // Property interactions
    Route::post('/properties/{property}/favorite', [PropertyController::class, 'toggleFavorite'])->name('properties.favorite');
    Route::post('/properties/{property}/message', [PropertyController::class, 'sendMessage'])->name('properties.message');
    
    // Admin property management
    Route::middleware('can:admin')->group(function () {
        Route::get('/admin/properties', [PropertyController::class, 'adminIndex'])->name('admin.properties.index');
        Route::post('/properties/{property}/approve', [PropertyController::class, 'approve'])->name('properties.approve');
        Route::post('/properties/{property}/reject', [PropertyController::class, 'reject'])->name('properties.reject');
    });
    
    // Admin user management
    Route::middleware('can:admin')->group(function () {
        Route::get('/admin/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
        Route::get('/admin/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('admin.users.show');
        Route::get('/admin/users/{user}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/admin/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.update');
        Route::post('/admin/users/{user}/toggle-verification', [App\Http\Controllers\Admin\UserController::class, 'toggleVerification'])->name('admin.users.toggle-verification');
        Route::post('/admin/users/{user}/toggle-suspension', [App\Http\Controllers\Admin\UserController::class, 'toggleSuspension'])->name('admin.users.toggle-suspension');
        Route::delete('/admin/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');
    });
    
    // Property show route (must come after specific routes)
    Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
    
    // Subscription routes
    Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::get('/subscriptions/create', [SubscriptionController::class, 'create'])->name('subscriptions.create');
    Route::post('/subscriptions', [SubscriptionController::class, 'store'])->name('subscriptions.store');
    Route::post('/subscriptions/cancel', [SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
    Route::match(['get', 'post'], '/subscriptions/callback', [SubscriptionController::class, 'paymentCallback'])->name('subscriptions.callback');
    
    // Payment gateway callbacks
    Route::post('/payment/bkash/callback', [SubscriptionController::class, 'bkashCallback'])->name('payment.bkash.callback');
    Route::post('/payment/nagad/callback', [SubscriptionController::class, 'nagadCallback'])->name('payment.nagad.callback');
    
    // Payment routes
    Route::post('/properties/{property}/feature', [PaymentController::class, 'featureProperty'])->name('properties.feature');
    Route::get('/payments/history', [PaymentController::class, 'history'])->name('payments.history');
    Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{payment}/verify', [PaymentController::class, 'verifyPayment'])->name('payments.verify');
    Route::get('/payments/callback', [PaymentController::class, 'featurePaymentCallback'])->name('payments.callback');
    
    // Message routes
    Route::post('/messages/{message}/read', [DashboardController::class, 'markMessageAsRead'])->name('messages.read');
});

// Admin routes
Route::middleware(['auth', 'verified', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin routes will be handled by Filament
});

// Chat routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/chat', [App\Http\Controllers\ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{propertyId}', [App\Http\Controllers\ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{propertyId}/send', [App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');
    
    // Admin Ad Management Routes
    Route::middleware(['can:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('ads', App\Http\Controllers\Admin\AdController::class);
        Route::get('ads/placement-guide', function () {
            return view('admin.ads.placement-guide');
        })->name('ads.placement-guide');
    });
    
    // Ad tracking routes
Route::post('/track-ad-view/{ad}', [App\Http\Controllers\AdController::class, 'trackView'])->name('ads.track.view');
Route::post('/track-ad-click/{ad}', [App\Http\Controllers\AdController::class, 'trackClick'])->name('ads.track.click');

});

// Admin payment management routes
Route::middleware(['auth', 'verified', 'can:admin'])->group(function () {
    Route::get('/admin/payments', [App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('admin.payments.index');
    Route::get('/admin/payments/pending', [App\Http\Controllers\Admin\PaymentController::class, 'pending'])->name('admin.payments.pending');
    Route::get('/admin/payments/{payment}', [App\Http\Controllers\Admin\PaymentController::class, 'show'])->name('admin.payments.show');
    Route::post('/admin/payments/{payment}/approve', [App\Http\Controllers\Admin\PaymentController::class, 'approve'])->name('admin.payments.approve');
    Route::post('/admin/payments/{payment}/reject', [App\Http\Controllers\Admin\PaymentController::class, 'reject'])->name('admin.payments.reject');
    Route::put('/admin/payments/{payment}/notes', [App\Http\Controllers\Admin\PaymentController::class, 'updateNotes'])->name('admin.payments.update-notes');
    
    // Admin Subscription Routes
    Route::get('/admin/subscriptions', [App\Http\Controllers\Admin\SubscriptionController::class, 'index'])->name('admin.subscriptions.index');
    Route::get('/admin/subscriptions/pending', [App\Http\Controllers\Admin\SubscriptionController::class, 'pending'])->name('admin.subscriptions.pending');
    Route::get('/admin/subscriptions/{subscription}', [App\Http\Controllers\Admin\SubscriptionController::class, 'show'])->name('admin.subscriptions.show');
    Route::post('/admin/subscriptions/{subscription}/approve', [App\Http\Controllers\Admin\SubscriptionController::class, 'approve'])->name('admin.subscriptions.approve');
    Route::post('/admin/subscriptions/{subscription}/reject', [App\Http\Controllers\Admin\SubscriptionController::class, 'reject'])->name('admin.subscriptions.reject');
    Route::post('/admin/subscriptions/{subscription}/cancel', [App\Http\Controllers\Admin\SubscriptionController::class, 'cancel'])->name('admin.subscriptions.cancel');
    
    // Admin Property Routes
    Route::get('/admin/properties', [App\Http\Controllers\Admin\PropertyController::class, 'index'])->name('admin.properties.index');
    Route::get('/admin/properties/pending', [App\Http\Controllers\Admin\PropertyController::class, 'pending'])->name('admin.properties.pending');
    Route::get('/admin/properties/{property}', [App\Http\Controllers\Admin\PropertyController::class, 'show'])->name('admin.properties.show');
    Route::post('/admin/properties/{property}/approve', [App\Http\Controllers\Admin\PropertyController::class, 'approve'])->name('admin.properties.approve');
    Route::post('/admin/properties/{property}/reject', [App\Http\Controllers\Admin\PropertyController::class, 'reject'])->name('admin.properties.reject');
});
