<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('post')) {
            return [
                'body' => ['required', 'string'],
                'commentable_id' => ['required', 'integer'],
                'commentable_type' => ['required', 'string'],
            ];
        }

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            return [
                'body' => ['required', 'string'],
            ];
        }

        return [];
    }
}