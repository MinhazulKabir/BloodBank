<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseBlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    protected function blogRules(mixed $ignoreId = null): array
    {
        $maxUploadKb = (int) config('bloodbank.max_upload_kb', 2048);

        return [
            'blog_picture' => ['nullable', 'image', 'mimes:png,jpg,jpeg,gif,webp', 'max:' . $maxUploadKb],
            'head_line' => [
                'required',
                'string',
                'max:191',
                Rule::unique('blogs', 'head_line')->withoutTrashed()->ignore($ignoreId),
            ],
            'post' => ['required', 'string'],
        ];
    }
}
