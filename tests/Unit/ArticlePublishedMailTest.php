<?php

namespace Tests\Unit;

use App\Mail\ArticlePublishedMail;
use App\Models\Article;
use Tests\TestCase;

class ArticlePublishedMailTest extends TestCase
{
    public function test_article_published_mail_has_correct_subject()
    {
        $article = new Article([
            'title' => 'Test Article',
        ]);

        $mail = new ArticlePublishedMail($article);

        $this->assertEquals(
            'Article Published',
            $mail->build()->subject
        );
    }

   
   
}