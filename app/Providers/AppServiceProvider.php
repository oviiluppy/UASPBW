<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\PengaturanAplikasi;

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
        // Tampilan paginasi sesuai desain (bukan bawaan Tailwind)
        Paginator::defaultView('partials.paginasi');

        View::composer(['layouts.app', 'auth.login', 'auth.password', 'laporan.index'], function ($view) {
            $view->with('logoUsaha', PengaturanAplikasi::where('kunci', 'logo_usaha')->value('nilai'));
        });
    }
}