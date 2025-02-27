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
        // $this->app->bind('path.public', function() {
        //     return base_path().'/../public_html/ujian.smpitinsansejahtera.sch.id2/';
        // });
        // $this->app->usePublicPath(realpath(base_path().'/../public_html/ujian.smpitinsansejahtera.sch.id/'));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
