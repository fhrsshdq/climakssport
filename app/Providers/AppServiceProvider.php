<?php

namespace App\Providers;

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
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        \Illuminate\Support\Facades\View::composer('customer.layout', function ($view) {
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('kendaraans') && \Illuminate\Support\Facades\Schema::hasTable('kategori_kendaraans')) {
                    $menuCars = \App\Models\Kendaraan::with('kategori')->orderBy('brand')->orderBy('name')->get();
                    $menuKategoris = \App\Models\KategoriKendaraan::withCount('kendaraans')->get();
                    $globalJenisServices = \Illuminate\Support\Facades\Schema::hasTable('jenis_services') 
                        ? \App\Models\JenisService::with('spareparts')->where('is_active', true)->get() 
                        : collect();
                    $globalSales = \Illuminate\Support\Facades\Schema::hasTable('sales') 
                        ? \App\Models\Sales::where('is_active', true)->get() 
                        : collect();

                    $view->with([
                        'menuCars' => $menuCars,
                        'menuKategoris' => $menuKategoris,
                        'globalJenisServices' => $globalJenisServices,
                        'globalSales' => $globalSales,
                    ]);
                } else {
                    $view->with([
                        'menuCars' => collect(),
                        'menuKategoris' => collect(),
                        'globalJenisServices' => collect(),
                        'globalSales' => collect(),
                    ]);
                }
            } catch (\Throwable $e) {
                $view->with([
                    'menuCars' => collect(),
                    'menuKategoris' => collect(),
                    'globalJenisServices' => collect(),
                    'globalSales' => collect(),
                ]);
            }
        });
    }
}
