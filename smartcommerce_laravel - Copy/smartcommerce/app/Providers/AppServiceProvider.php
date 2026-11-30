<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Review;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('place-orders', fn (User $user) => $user->role === 'customer');

        Paginator::defaultView('components.pagination');
        Paginator::defaultSimpleView('components.pagination');

        View::composer('*', function ($view) {
            $view->with('store', StoreSetting::values());
        });

        View::composer('layouts.admin', function ($view) {
            $view->with([
                'adminNewOrders' => Order::where('status', 'new')->count(),
                'adminPendingReviews' => Review::where('is_approved', false)->count(),
                'adminUnreadMessages' => ContactMessage::where('is_read', false)->count(),
            ]);
        });
    }
}
