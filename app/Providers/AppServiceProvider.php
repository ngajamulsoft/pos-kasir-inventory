<?php

namespace App\Providers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Observers\PurchaseObserver;
use App\Observers\PurchaseItemObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         Paginator::defaultView('vendor.pagination.custom');
         Purchase::observe(PurchaseObserver::class);
         PurchaseItem::observe(PurchaseItemObserver::class);
    }
}
