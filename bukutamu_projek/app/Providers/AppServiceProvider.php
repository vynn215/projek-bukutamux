<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        View::composer('*', function ($view) {
            static $brand = null;
            if ($brand === null) {
                try {
                    $url = fn ($k) => ($p = Setting::val($k)) ? Storage::disk('public')->url($p) : null;
                    $brand = [
                        'name' => Setting::val('brand_name', 'Buku Tamu'),
                        'color' => Setting::val('primary_color', '#4f46e5'),
                        'logo' => $url('logo'),
                        'bg' => $url('background'),
                    ];
                } catch (\Throwable $e) {
                    $brand = ['name' => 'Buku Tamu', 'color' => '#4f46e5', 'logo' => null, 'bg' => null];
                }
            }
            $view->with('brand', $brand);
        });
    }
}
