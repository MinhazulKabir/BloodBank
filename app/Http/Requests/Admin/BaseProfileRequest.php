<?php

namespace App\Http\Requests\Admin;

use App\Profile;
use App\Support\BloodGroup;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Throwable;

abstract class BaseProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Shared validation rules for creating and updating donor profiles.
     */
    protected function profileRules(mixed $ignoreId = null): array
    {
        $displayFormat = config('app.date_format', 'd-m-Y');

        return [
            'profile_picture' => ['nullable', 'image', 'mimes:png,jpg,jpeg,gif,webp', 'max:2048'],
            'name' => ['required', 'string', 'min:3', 'max:60'],
            'phone_number' => [
                'required',
                'string',
                'max:25',
                Rule::unique('profiles', 'phone_number')->ignore($ignoreId),
            ],
            'email' => ['nullable', 'email', 'max:150'],
            'faceebook_id' => ['nullable', 'string', 'max:255'],
            'blood_group' => ['required', Rule::in(BloodGroup::keys())],
            'status' => ['required', Rule::in([Profile::STATUS_AVAILABLE, Profile::STATUS_UNAVAILABLE])],
            'last_donation' => [
                'nullable',
                function (string $attribute, mixed $value, \Closure $fail) use ($displayFormat): void {
                    $str = trim((string) $value);
                    if ($str === '') {
                        return;
                    }
                    foreach ([$displayFormat, 'Y-m-d'] as $format) {
                        try {
                            Carbon::createFromFormat($format, $str);
                            return;
                        } catch (Throwable $e) {
                            // Try next format.
                        }
                    }
                    $fail("The {$attribute} must match {$displayFormat} or YYYY-MM-DD.");
                },
            ],
            'location' => ['required', 'string', 'max:160'],
            'details_information' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
