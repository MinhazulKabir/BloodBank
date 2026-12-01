<?php

namespace App\Http\Requests\Admin;

class UpdateProfilesRequest extends BaseProfileRequest
{
    public function rules(): array
    {
        return $this->profileRules($this->route('profile'));
    }
}
