<?php

namespace App\Providers;

use Illuminate\Support\Facades\View; // Tambahkan ini
use App\Models\Profile; // Tambahkan ini
use Illuminate\Support\ServiceProvider;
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
        // Bagikan data profil ke semua view
        // Kita gunakan try-catch agar tidak error saat menjalankan perintah artisan sebelum tabel dibuat
        try {
            if (Schema::hasTable('profiles')) {
                $profil = Profile::first();
                View::share('profil', $profil);
            }
        } catch (\Exception $e) {
            // Biarkan kosong jika terjadi error, misalnya saat database belum siap
        }
    }
}
