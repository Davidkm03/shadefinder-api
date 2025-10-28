<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ShadeController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\WidgetGeneratorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Productos
    Route::resource('products', ProductController::class)->only(['index', 'show', 'destroy']);
    Route::post('/products/sync-shopify', [ProductController::class, 'syncShopify'])->name('products.sync');
    
    // Tonos
    Route::resource('shades', ShadeController::class);
    
    // Configuraciones
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/test-shopify', [SettingController::class, 'testShopifyConnection'])->name('settings.test-shopify');
    Route::post('/settings/test-openai', [SettingController::class, 'testOpenAIConnection'])->name('settings.test-openai');
    
    // Generador de Widget
    Route::get('/widget-generator', [WidgetGeneratorController::class, 'index'])->name('widget.generator');
    Route::post('/widget-generator', [WidgetGeneratorController::class, 'generate'])->name('widget.generate');
});

require __DIR__.'/auth.php';
