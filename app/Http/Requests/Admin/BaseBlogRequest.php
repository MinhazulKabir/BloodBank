<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseBlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function blogRules(mixed $ignoreId = null): array
    {
        return [
            'blog_picture' => ['nullable', 'image', 'mimes:png,jpg,jpeg,gif,webp', 'max:2048'],
            'head_line' => [
                'required',
                'string',
                'max:191',
                Rule::unique('blogs', 'head_line')->ignore($ignoreId),
            ],
            'post' => ['required', 'string'],
        ];
    }
}
