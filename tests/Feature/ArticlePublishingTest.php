<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Jobs\SendArticleNotificationJob;
use App\Events\ArticlePublished;
use App\Notifications\NewArticleNotification;

class ArticlePublishingTest extends TestCase
{
    use RefreshDatabase;
public function test_article_publishing_side_effects_work()
{
    Queue::fake();
    Event::fake();

    $writer = User::factory()->create([
        'role' => 'writer',
    ]);

    $payload = [
        'title' => 'Test Article',
        'slug' => 'test-article',
        'content' => str_repeat('content ', 20),
        'status' => 'published',
    ];

    $response = $this->actingAs($writer, 'sanctum')
        ->postJson('/api/v1/articles', $payload);

    $response->assertStatus(201);

   
    Queue::assertPushed(\App\Jobs\SendArticleNotificationJob::class);

    
}
    public function test_guest_cannot_publish_article()
    {
        $response = $this->postJson('/api/v1/articles', [
            'title' => 'Fail',
            'slug' => 'fail',
            'content' => str_repeat('content ', 20),
            'status' => 'published',
        ]);

        $response->assertStatus(401);
    }
}