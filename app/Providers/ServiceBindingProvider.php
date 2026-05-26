<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Services\Contracts\CommentServiceInterface;
use App\Services\Contracts\TagServiceInterface;
use App\Services\Contracts\AttachmentServiceInterface;

use App\Services\CommentService;
use App\Services\TagService;
use App\Services\AttachmentService;

class ServiceBindingProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CommentServiceInterface::class,
            CommentService::class
        );

        $this->app->bind(
            TagServiceInterface::class,
            TagService::class
        );

        $this->app->bind(
            AttachmentServiceInterface::class,
            AttachmentService::class
        );
    }
}
