<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

class StoreProfileRequest extends BaseProfileRequest
{
    public function rules(): array
    {
        return $this->profileRules();
    }
}
