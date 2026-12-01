<?php

namespace App\Http\Requests\Admin;

class StoreProfilesRequest extends BaseProfileRequest
{
    public function rules(): array
    {
        return $this->profileRules();
    }
}
