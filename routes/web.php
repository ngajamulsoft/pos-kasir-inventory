<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserProfileController;
use App\Http\Controllers\Checkout\CheckoutController;
use App\Http\Controllers\cms\AboutController;
use App\Http\Controllers\cms\FooterController;
use App\Http\Controllers\Cms\HeaderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\frontend\MenuController;
use App\Http\Controllers\pos\TransaksiController;
use App\Http\Controllers\Product\CategoryController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Product\VariantController;
use App\Livewire\Inventory\Purchase;
use App\Livewire\Inventory\RawMaterial;
use App\Livewire\Inventory\StockMovement;
use App\Livewire\Inventory\Supplier;
use App\Livewire\Transaction\History;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

Route::middleware('auth')->group(function(){
    Route::get('/dashboard',[DashboardController::class,'index'])
    ->name('dashboard');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth','role:superadmin'])
    ->group(function(){
        Route::resource('users',UserController::class);
        Route::resource('roles',RoleController::class);
        Route::resource('permissions',PermissionController::class);

        Route::put('users/{id}/status',[UserController::class,'updateStatus'])->name('users.updateStatus');
    });
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth','role:superadmin|admin'])
    ->group(function(){
        Route::get('/dashboard',[AdminDashboardController::class,'index'])
            ->name('dashboard');
    });

Route::prefix('user')
    ->name('user.')
    ->middleware(['auth','role:superadmin|admin|user'])
    ->group(function(){
        Route::get('profile',[UserProfileController::class, 'index'])->name('profile.index');
        Route::get('profile/edit',[UserProfileController::class, 'edit'])->name('profile.edit');
        Route::post('profile/update',[UserProfileController::class, 'update'])->name('profile.update');
    });

Route::prefix('products')
    ->name('products.')
    ->middleware(['auth','role:superadmin'])
    ->group(function(){
        Route::resource('categories',CategoryController::class);
        Route::resource('products',ProductController::class);
        Route::resource('variants',VariantController::class);
    });

Route::prefix('cms')
    ->name('cms.')
    ->middleware(['auth','role:superadmin|admin'])
    ->group(function(){
        Route::resource('header',HeaderController::class);
        Route::get('about',[AboutController::class,'index'])->name('about.index');
        Route::get('about/slider/edit/{id}',[AboutController::class,'sliderEdit'])->name('about.slider.edit');
        Route::put('about/slider/update/{id}',[AboutController::class,'sliderUpdate'])->name('about.slider.update');
        Route::get('about/edit/{id}',[AboutController::class,'aboutEdit'])->name('about.edit');
        Route::put('about/update/{id}',[AboutController::class,'aboutUpdate'])->name('about.update');
        Route::get('footer',[FooterController::class,'index'])->name('footer.index');
        Route::get('footer/edit/{id}',[FooterController::class,'edit'])->name('footer.edit');
        Route::put('footer/update/{id}',[FooterController::class,'update'])->name('footer.update');
        
    });

Route::prefix('pos')
    ->name('pos.')
    ->middleware(['auth','role:superadmin|admin'])
    ->group(function(){
        Route::get('transaksi',[TransaksiController::class,'index'])->name('transaksi.index');
    });

Route::prefix('checkout')
    ->name('checkout.')
    ->middleware(['auth','role:superadmin|admin'])
    ->group(function(){
        Route::get('pembayaran',[CheckoutController::class,'index'])->name('pembayaran.index');
    });

Route::prefix('transaction')
    ->name('transaction.')
    ->middleware(['auth','role:superadmin|admin'])
    ->group(function(){
        Route::get('/history',History::class)->name('history');
    });

Route::prefix('inventory')
    ->name('inventory.')
    ->middleware(['auth','role:superadmin'])
    ->group(function(){
        Route::get('/supplier',Supplier::class)->name('supplier');
        Route::get('/supplier/create',Supplier::class)->name('supplier.create');
        Route::get('/supplier/edit/{id}',Supplier::class)->name('supplier.edit');

        Route::get('/raw-materials',RawMaterial::class)->name('raw_materials');
        Route::get('/raw-materials/create',RawMaterial::class)->name('raw_materials.create');
        Route::get('/raw-materials/edit/{id}',RawMaterial::class)->name('raw_materials.edit');

        Route::get('/purchases',Purchase::class)->name('purchases');
        Route::get('/stock-movements',StockMovement::class)->name('stock_movements');
    });