<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttachmentRequest;
use App\Models\Article;
use App\Services\Contracts\AttachmentServiceInterface;

class AttachmentController extends Controller
{
    public function __construct(
        protected AttachmentServiceInterface $attachmentService
    ) {}

    public function store(
        StoreAttachmentRequest $request,
        Article $article
    ) {
        $attachment = $this->attachmentService->upload(
            $request->file('file'),
    $request->attachable_type,
    $request->attachable_id
        );

        return response()->json($attachment, 201);
       
    }
}