<?php

namespace App\Services;

use App\Models\Attachment;
use App\Models\Article;
use App\Models\User;
use App\Services\Contracts\AttachmentServiceInterface;

class AttachmentService implements AttachmentServiceInterface
{
    public function upload($file, $type, $id)
{
    $model = match ($type) {
        'article' => Article::findOrFail($id),
        'user' => User::findOrFail($id),
    };

    $path = $file->store('attachments');

    return $model->attachments()->create([
        'file_path' => $path,
        'file_name' => $file->getClientOriginalName(),
    ]);
}
}