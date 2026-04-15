<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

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
        // Fix for MySQL key length issue (common in some hostings)
        Schema::defaultStringLength(191);

        // --- DEFINISI GATE 'is-owner' ---
        // Ini adalah logika inti untuk menentukan siapa Owner
        Gate::define('is-owner', function (User $user) {
            // 1. Cek jika dia memang Role Owner asli
            if ($user->role === 'owner') {
                return true;
            }

            // 2. Cek jika dia punya Akses Sementara DAN waktunya belum habis
            if ($user->temp_access_expires_at && now()->lt($user->temp_access_expires_at)) {
                return true;
            }

            return false;
        });
    }
}