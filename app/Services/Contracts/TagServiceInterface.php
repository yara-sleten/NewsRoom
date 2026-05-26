<?php

namespace App\Services\Contracts;

interface TagServiceInterface
{
    public function attachTags($model, array $tags);
}