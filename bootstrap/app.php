<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Jobs\WeeklyArticlesReportJob;
use Illuminate\Console\Scheduling\Schedule;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        then: function () {
            \Illuminate\Support\Facades\RateLimiter::for('api', function ($request) {
                return \Illuminate\Cache\RateLimiting\Limit::perMinute(60)
                    ->by($request->user()?->id ?: $request->ip());
            });
        }
    )

    ->withSchedule(function (Schedule $schedule) {

        // 1 Job (Weekly report)
        $schedule->job(new WeeklyArticlesReportJob())
            ->weekly(); //every week 

        // 2 Command (report log)
        $schedule->command('articles:report')
            ->weeklyOn(5, '08:00'); // Friday 8 AM
    })

    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\ApiRequestLogger::class);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
