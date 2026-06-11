<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApiResponseStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_articles_list_contains_data_and_meta()
    {
        $writer = User::factory()->create([
            'role' => 'writer',
        ]);

        Article::create([
            'user_id' => $writer->id,
            'title' => 'Test Article',
            'slug' => 'test-article',
            'content' => str_repeat('content ', 20),
            'status' => 'published',
        ]);

        $response = $this->actingAs($writer)
            ->getJson('/api/v1/articles');

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'data',
            'meta',
        ]);
    }
    public function test_article_details_do_not_expose_sensitive_data()
{
    $writer = User::factory()->create([
        'role' => 'writer',
        'password' => bcrypt('secret123'),
    ]);

    $article = Article::create([
        'user_id' => $writer->id,
        'title' => 'Sensitive Test',
        'slug' => 'sensitive-test',
        'content' => str_repeat('content ', 20),
        'status' => 'published',
    ]);

    $response = $this->actingAs($writer)
        ->getJson("/api/v1/articles/{$article->id}");

    $response->assertStatus(200);

    $response->assertJsonMissingPath('user.password');
    $response->assertJsonMissingPath('user.remember_token');
}
}