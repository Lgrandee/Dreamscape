<?php

use App\Livewire\Pages\ItemsCatalog;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// Admin login page
Route::view('/admin/login', 'pages.auth.admin-login')->name('admin.login');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('catalog', ItemsCatalog::class)->name('items.catalog');
});

// Admin routes - only accessible to administrators
Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::view('admin/dashboard', 'admin.dashboard')->name('admin.dashboard');
    Route::view('admin/users', 'admin.users')->name('admin.users');
    Route::view('admin/settings', 'admin.settings')->name('admin.settings');
});

require __DIR__.'/settings.php';
