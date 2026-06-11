<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Article;
use App\Models\Attachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AttachmentUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_writer_can_upload_attachment()
    {
        Storage::fake('public');

        $writer = User::factory()->create([
            'role' => 'writer',
        ]);

       $article = Article::create([
    'user_id' => $writer->id,
    'title' => 'Test Article',
    'slug' => 'test-article',
    'content' => str_repeat('content ', 20),
    'status' => 'published',
]);

        $file = UploadedFile::fake()->create(
            'document.pdf',
            100,
            'application/pdf'
        );

        $response = $this->actingAs($writer, 'sanctum')
            ->postJson('/api/v1/attachments', [
                'file' => $file,
                'attachable_id' => $article->id,
                'attachable_type' => 'article',
            ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('attachments', [
            'attachable_id' => $article->id,
            'attachable_type' => Article::class,
        ]);

        $this->assertDatabaseCount('attachments', 1);
    }
}