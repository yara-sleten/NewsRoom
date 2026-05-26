<?php

namespace App\Services\Contracts;

interface CommentServiceInterface
{
    public function store(array $data);

    public function update($comment, array $data);

    public function delete($comment);
}