<?php

namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Tests\TestCase;
use App\Models\Article;
class ArticleManagementTest extends TestCase
{
     use RefreshDatabase;
    public function test_guest_cannot_view_articles(): void
    {
        $response = $this->getJson('/api/v1/articles');

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_view_articles(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->getJson('/api/v1/articles');

        $response->assertStatus(200);
    }

    public function test_writer_can_create_article(): void
{
    $writer = User::factory()->create([
        'role' => 'writer',
    ]);

    $response = $this
        ->actingAs($writer)
        ->postJson('/api/v1/articles', [
            'title' => 'This is a valid article title',
            'content' => str_repeat('A', 120),
            'status' => 'draft',
        ]);

    $response->assertStatus(201);

    $this->assertDatabaseHas('articles', [
        'title' => 'This is a valid article title',
    ]);
}
public function test_reader_cannot_create_article(): void
{
    $reader = User::factory()->create([
        'role' => 'reader',
    ]);

    $response = $this
        ->actingAs($reader)
        ->postJson('/api/v1/articles', [
            'title' => 'This is a valid article title',
            'content' => str_repeat('A', 120),
            'status' => 'draft',
        ]);

    $response->assertStatus(403);
}

public function test_article_creation_requires_valid_data(): void
{
    $writer = User::factory()->create([
        'role' => 'writer',
    ]);

    $response = $this
        ->actingAs($writer)
        ->postJson('/api/v1/articles', [
            'title' => 'short',
            'content' => 'too short',
            'status' => 'invalid-status',
        ]);

    $response->assertStatus(422);

    $response->assertJsonValidationErrors([
        'title',
        'content',
        'status',
    ]);
}
public function test_owner_can_delete_own_article(): void
{
    $writer = User::factory()->create([
        'role' => 'writer',
    ]);

    $article = Article::create([
        'user_id' => $writer->id,
        'title' => 'Article For Delete Test',
        'slug' => 'article-for-delete-test',
        'content' => str_repeat('A', 120),
        'status' => 'draft',
    ]);

    $response = $this
        ->actingAs($writer)
        ->deleteJson("/api/v1/articles/{$article->id}");

    $response->assertStatus(200);

    $this->assertDatabaseMissing('articles', [
        'id' => $article->id,
    ]);
}

public function test_admin_can_delete_any_article(): void
{
    $owner = User::factory()->create([
        'role' => 'writer',
    ]);

    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $article = Article::create([
        'user_id' => $owner->id,
        'title' => 'Admin Delete Test',
        'slug' => 'admin-delete-test',
        'content' => str_repeat('A', 120),
        'status' => 'draft',
    ]);

    $response = $this
        ->actingAs($admin)
        ->deleteJson("/api/v1/articles/{$article->id}");

    $response->assertStatus(200);

    $this->assertDatabaseMissing('articles', [
        'id' => $article->id,
    ]);
}
public function test_user_cannot_delete_another_users_article(): void
{
    $owner = User::factory()->create([
        'role' => 'writer',
    ]);

    $anotherUser = User::factory()->create([
        'role' => 'writer',
    ]);

    $article = Article::create([
        'user_id' => $owner->id,
        'title' => 'Forbidden Delete Test',
        'slug' => 'forbidden-delete-test',
        'content' => str_repeat('A', 120),
        'status' => 'draft',
    ]);

    $response = $this
        ->actingAs($anotherUser)
        ->deleteJson("/api/v1/articles/{$article->id}");

    $response->assertStatus(403);
}
}