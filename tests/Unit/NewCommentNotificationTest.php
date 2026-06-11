<?php

namespace Tests\Unit;
use App\Models\User;
use App\Notifications\NewCommentNotification;
use Tests\TestCase;

class NewCommentNotificationTest extends TestCase
{
    public function test_new_comment_notification_uses_mail_for_writer()
    {
        $writer = User::factory()->make([
            'role' => 'writer',
        ]);

        $notification = new NewCommentNotification();

        $this->assertEquals(
            ['mail'],
            $notification->via($writer)
        );
    }

    public function test_new_comment_notification_uses_database_for_admin()
    {
        $admin = User::factory()->make([
            'role' => 'admin',
        ]);

        $notification = new NewCommentNotification();

        $this->assertEquals(
            ['database'],
            $notification->via($admin)
        );
    }

    

        
}