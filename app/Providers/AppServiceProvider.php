<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; 
use App\Models\User;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    
    public function register(): void
    {
        //
    }

   
    public function boot(): void 
    {
        
        Gate::define('admin', function (User $user) {
         
            return $user->role === 'admin';
        });

       
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}