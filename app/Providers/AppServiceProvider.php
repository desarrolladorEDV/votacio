<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;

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
    public function boot()
{
    Inertia::share([
        'auth' => function () {
            $user = auth()->user();
            return [
                'user'  => $user ? $user->only('id', 'first_name', 'last_name', 'documento') : null,
                'roles' => $user ? $user->getRoleNames()->toArray() : [],
            ];
        },
    ]);
}
}
