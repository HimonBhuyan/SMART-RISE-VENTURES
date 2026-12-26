<?php

namespace App\Providers;

use App\Models\ClientReview;
use App\Models\IndustrySector;
use App\Models\QuoteInquiry;
use App\Models\Service;
use Database\Seeders\ClientReviewSeeder;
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

        if (
            ! $this->app->runningInConsole() &&
            (getenv('VERCEL') || isset($_SERVER['VERCEL'])) &&
            ! Schema::hasTable('client_reviews')
        ) {
            try {
                Artisan::call('migrate', ['--force' => true]);
                Artisan::call('db:seed', ['--class' => ClientReviewSeeder::class, '--force' => true]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        View::composer('layouts.app', function ($view): void {
            $navServices = Schema::hasTable('services')
                ? Service::query()->orderBy('order_number')->get(['order_number', 'slug', 'title', 'category'])
                : collect();

            $view->with('navServices', $navServices);
        });

        View::composer('layouts.admin', function ($view): void {
            $counts = [
                'new_inquiries' => Schema::hasTable('quote_inquiries')
                    ? QuoteInquiry::query()->where('status', 'new')->count()
                    : 0,
                'total_inquiries' => Schema::hasTable('quote_inquiries')
                    ? QuoteInquiry::count()
                    : 0,
                'services' => Schema::hasTable('services')
                    ? Service::count()
                    : 0,
                'sectors' => Schema::hasTable('industry_sectors')
                    ? IndustrySector::count()
                    : 0,
                'reviews' => Schema::hasTable('client_reviews')
                    ? ClientReview::count()
                    : 0,
            ];

            $view->with('adminCounts', $counts);
        });
    }
}
