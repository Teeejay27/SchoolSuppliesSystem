<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        // Admin Gates
        Gate::define('access-admin-panel', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manage-products', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manage-users', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('view-all-orders', function (User $user) {
            return $user->role === 'admin';
        });

        // Staff Gates
        Gate::define('access-staff-panel', function (User $user) {
            return in_array($user->role, ['admin', 'staff']);
        });

        Gate::define('process-orders', function (User $user) {
            return in_array($user->role, ['admin', 'staff']);
        });

        Gate::define('view-inventory', function (User $user) {
            return in_array($user->role, ['admin', 'staff']);
        });

        // Customer Gates
        Gate::define('place-order', function (User $user) {
            return $user->role === 'customer';
        });

        Gate::define('view-own-orders', function (User $user) {
            return $user->role === 'customer';
        });
    }
}
