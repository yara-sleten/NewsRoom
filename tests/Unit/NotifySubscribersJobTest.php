<?php

namespace Tests\Unit;

use App\Jobs\NotifySubscribersJob;
use App\Mail\ArticlePublishedMail;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewCommentNotification;
use Tests\TestCase;

class NotifySubscribersJobTest extends TestCase
{
    
    public function test_notify_subscribers_job_stores_article()
    {
        $article = new Article([
            'title' => 'Test Article',
        ]);

        $job = new NotifySubscribersJob($article);

        $this->assertSame(
            $article,
            $job->article
        );
    }
}