<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(auth()->user()->role, ['admin', 'writer']);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim($this->title),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'min:10',
                'unique:articles,title',
            ],

            'content' => [
                'required',
                'min:100',
            ],

            'status' => [
                'required',
                'in:draft,published,archived',
            ],
        ];
    }
}
