<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

class StoreBlogRequest extends BaseBlogRequest
{
    public function rules(): array
    {
        return $this->blogRules();
    }
}
