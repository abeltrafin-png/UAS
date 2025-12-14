<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Menu;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Collection;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Gunakan composer untuk membagikan variabel ke semua view
        View::composer('*', function ($view) {
            // Pastikan tabel 'menus' ada untuk menghindari error saat migrasi
            if (Schema::hasTable('menus')) {
                // Ambil semua menu yang merupakan parent (parent_id adalah null)
                // dan langsung load relasi children-nya
                $menus = Menu::whereNull('parent_id')->with('children')->get();
                
                // Kirim variabel $menus ke semua view
                $view->with('menus', $menus);
            } else {
                // Jika tabel belum ada, kirim koleksi kosong
                $view->with('menus', new Collection());
            }
        });
    }
}