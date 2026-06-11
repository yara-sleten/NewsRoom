<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewCommentNotification;

class CommentSystemTest extends TestCase
{
    use RefreshDatabase;

public function test_reader_can_create_comment(): void
{
    Notification::fake();

    $reader = User::factory()->create(['role' => 'reader']);
    $writer = User::factory()->create(['role' => 'writer']);

    $article = Article::create([
        'user_id' => $writer->id,
        'title' => 'Comment Test Article',
        'slug' => 'comment-test-article',
        'content' => str_repeat('A', 120),
        'status' => 'published',
    ]);

    $response = $this->actingAs($reader, 'sanctum')
        ->postJson('/api/v1/comments', [
            'body' => 'This is a test comment',
            'commentable_id' => $article->id,
            'commentable_type' => Article::class,
        ]);

    $response->assertStatus(201);

    $this->assertDatabaseHas('comments', [
        'body' => 'This is a test comment',
        'user_id' => $reader->id,
    ]);

    Notification::assertSentTo(
        $writer,
        NewCommentNotification::class
    );
}}