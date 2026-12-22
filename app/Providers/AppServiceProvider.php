<?php

namespace App\Providers;

use App\Models\Service;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (
            ! $this->app->runningInConsole() &&
            getenv('VERCEL') &&
            config('database.default') === 'sqlite' &&
            ! Schema::hasTable('services')
        ) {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);
        }

        View::composer('layouts.app', function ($view): void {
            $navServices = Schema::hasTable('services')
                ? Service::query()->orderBy('order_number')->get(['order_number', 'slug', 'title', 'category'])
                : collect();

            $view->with('navServices', $navServices);
        });
    }
}
