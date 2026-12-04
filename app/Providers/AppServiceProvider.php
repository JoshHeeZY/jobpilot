<?php

namespace App\Providers;

use App\Contracts\CvMatcher;
use App\Services\Matching\DemoCvMatcher;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Whenever code asks for a CvMatcher, give it the engine chosen in config/jobpilot.php.
        $this->app->bind(CvMatcher::class, fn () => match (config('jobpilot.matcher')) {
            'demo' => new DemoCvMatcher,
            default => throw new InvalidArgumentException('Unknown CV_MATCHER: '.config('jobpilot.matcher')),
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
