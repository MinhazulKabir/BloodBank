<?php

namespace App\Http\Requests\Admin;

class UpdateBlogsRequest extends BaseBlogRequest
{
    public function rules(): array
    {
        return $this->blogRules($this->route('blog'));
    }
}
