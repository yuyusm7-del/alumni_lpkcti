<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade; // <-- 1. Import Kelas Blade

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
        // 2. Daftarkan komponen x-admin-layout
        Blade::component('admin-layout', \Illuminate\View\AnonymousComponent::class, 'layouts.admin');

        // Catatan: Jika Anda menggunakan Laravel 10/11 atau lebih baru,
        // sintaks ini mungkin lebih bersih:
        // Blade::component('layouts.admin', 'admin-layout');

        // Namun, sintaks di atas (menggunakan AnonymousComponent::class) 
        // adalah cara yang paling umum digunakan oleh Breeze.
    }
}
