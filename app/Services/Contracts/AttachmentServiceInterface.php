<?php

namespace App\Services\Contracts;

interface AttachmentServiceInterface
{
    public function upload($file, $type, $id);
}