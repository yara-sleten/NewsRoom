<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAttachmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Clean data before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'attachable_type' => strtolower(trim($this->attachable_type)),
        ]);
    }

    /**
     * Validation rules.
     */
    public function rules(): array
    {
        return [

            'file' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf,doc,docx',
                'max:5120',
            ],

            'attachable_id' => [
                'required',
                'integer',
            ],

            'attachable_type' => [
                'required',
                'string',

                Rule::in([
                    'article',
                    'user',
                ]),
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [

            'file.required' => 'Attachment file is required.',
            'file.mimes' => 'Allowed file types: jpg, jpeg, png, pdf, doc, docx.',
            'file.max' => 'Maximum file size is 5MB.',

            'attachable_id.required' => 'Attachable ID is required.',

            'attachable_type.required' => 'Attachable type is required.',
            'attachable_type.in' => 'Attachable type must be article or user.',
        ];
    }
}
