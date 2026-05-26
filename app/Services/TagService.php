<?php

namespace App\Services;

use App\Services\Contracts\TagServiceInterface;

class TagService implements TagServiceInterface
{
    public function attachTags($model, array $tags)
    {
        $model->tags()->sync($tags);
    }
}