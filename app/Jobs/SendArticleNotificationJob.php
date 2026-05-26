<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendArticleNotificationJob implements ShouldQueue
{
    use Queueable;
     public $tries = 3;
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
        // test Notification in log
        //  Log::info('Notification sent in background!');

        //  job faild
        // throw new \Exception('Job failed!');

        $users = User::all();
        foreach ($users as $user) {
        $user->notify(new NewArticleNotification());
    }
}
}