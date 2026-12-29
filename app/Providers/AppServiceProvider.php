<?php

namespace App\Providers;

use App\Models\Obat;
use Illuminate\Support\Facades\View;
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
        // Data peringatan stok untuk dashboard admin
        View::composer('admin.dashboard', function ($view) {
            $view->with('obatPerluRestok', Obat::where('stok', '<=', config('klinik.stok_menipis'))
                ->orderBy('stok')
                ->get());
        });
    }
}
