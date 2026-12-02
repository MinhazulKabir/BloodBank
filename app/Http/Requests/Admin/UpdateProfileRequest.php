<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

class UpdateProfileRequest extends BaseProfileRequest
{
    public function rules(): array
    {
        return $this->profileRules($this->route('profile'));
    }
}
