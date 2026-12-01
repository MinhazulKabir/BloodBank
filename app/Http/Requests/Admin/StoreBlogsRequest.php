<?php

namespace App\Http\Requests\Admin;

class StoreBlogsRequest extends BaseBlogRequest
{
    public function rules(): array
    {
        return $this->blogRules();
    }
}
