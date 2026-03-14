<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // Pastikan ini ada
use App\Models\User;                 // Pastikan ini ada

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
    public function boot(): void // Pastikan kata "public" ini berada di DALAM class
    {
        Gate::define('admin', function (User $user) {
            return $user->role === 'admin';
        });
    }
} // Tanda kurung penutup class harus paling bawah