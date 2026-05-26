<?php

namespace App\Jobs;

use App\Models\Article;
use App\Models\User;
use App\Notifications\WeeklyReportNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class WeeklyArticlesReportJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('JOB STARTED');

    try {
        // $count = \App\Models\Article::where('created_at', '>=', now()->subWeek())->count();

        // Log::info('COUNT IS: ' . $count);

        // Log::info("Weekly Report: {$count} articles published this week");

        
         $count = Article::where('created_at', '>=', now()->subWeek())->count();
         $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
        $admin->notify(new WeeklyReportNotification($count));
    }

    } catch (\Throwable $e) {
        Log::error('JOB FAILED: ' . $e->getMessage());

       
    }
    }
}
