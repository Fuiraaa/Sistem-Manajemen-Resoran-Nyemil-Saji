<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Redirect ke dashboard berdasarkan role
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('kasir')) {
            return redirect()->route('kasir.table.grid');
        } elseif ($user->hasRole('koki')) {
            return redirect()->route('koki.kitchen');
        }
        
        return view('dashboard');
    })->name('dashboard');

    // Admin routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', App\Livewire\Admin\Dashboard::class)->name('dashboard');
        Route::get('/table-management', App\Livewire\Admin\TableManagement::class)->name('table.management');
        Route::get('/user-management', App\Livewire\Admin\UserManagement::class)->name('user.management');
        Route::get('/financial-report', App\Livewire\Admin\FinancialReport::class)->name('financial.report');
        Route::get('/menu-management', App\Livewire\Admin\MenuManagement::class)->name('menu.management');
        Route::get('/discounts', App\Livewire\Admin\DiscountManagement::class)->name('discounts');
        Route::get('/settings', App\Livewire\Admin\SystemSettings::class)->name('settings');
    });

    // Kasir routes  
    Route::middleware(['role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/table-grid', App\Livewire\Kasir\TableGrid::class)->name('table.grid');
        Route::get('/create-order', App\Livewire\Kasir\CreateOrder::class)->name('order.create');
        Route::get('/payment', App\Livewire\Kasir\PaymentProcess::class)->name('payment.process');
    });

    // Koki routes
    Route::middleware(['role:koki'])->prefix('koki')->name('koki.')->group(function () {
        Route::get('/kitchen', App\Livewire\Koki\KitchenDisplay::class)->name('kitchen');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
