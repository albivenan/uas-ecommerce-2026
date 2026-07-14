<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\Theme;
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
        Schema::defaultStringLength(191);

        View::composer('*', function ($view) {
            try {
                // Gunakan sesi tema kustomer jika ada, jika tidak fallback ke tema utama admin
                $themeId = session('customer_theme_id');
                
                if ($themeId) {
                    $activeTheme = \App\Models\Theme::find($themeId);
                } else {
                    $activeTheme = \App\Models\Theme::where('is_active', true)->first();
                }

                // Fallback terakhir jika tema tidak ditemukan di database
                if (!$activeTheme) {
                    $activeTheme = \App\Models\Theme::where('is_active', true)->first();
                }
                
                $view->with('activeTheme', $activeTheme);
            } catch (\Exception $e) {
                $view->with('activeTheme', null);
            }
        });
    }
}
