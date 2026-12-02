<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\BloodGroup;
use App\Enums\DonorStatus;
use App\Models\Profile;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('status')) {
            $this->merge([
                'status' => strtolower(trim((string) $this->input('status'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function profileRules(mixed $ignoreId = null): array
    {
        $displayFormat = (string) config('bloodbank.date_format', 'd-m-Y');
        $maxUploadKb = (int) config('bloodbank.max_upload_kb', 2048);

        return [
            'profile_picture' => ['nullable', 'image', 'mimes:png,jpg,jpeg,gif,webp', 'max:' . $maxUploadKb],
            'name' => ['required', 'string', 'min:3', 'max:60'],
            'phone_number' => [
                'required',
                'string',
                'max:25',
                Rule::unique('profiles', 'phone_number')->withoutTrashed()->ignore($ignoreId),
            ],
            'email' => ['nullable', 'email', 'max:150'],
            'facebook_url' => ['nullable', 'string', 'max:255'],
            'blood_group' => ['required', Rule::enum(BloodGroup::class)],
            'status' => ['required', Rule::enum(DonorStatus::class)],
            'last_donation' => [
                'nullable',
                function (string $attribute, mixed $value, Closure $fail) use ($displayFormat): void {
                    $str = trim((string) $value);
                    if ($str === '') {
                        return;
                    }

                    $parsed = Profile::parseStrictDate($str, [$displayFormat, 'Y-m-d']);
                    if ($parsed === null) {
                        $fail("The {$attribute} must be a valid date in {$displayFormat} or YYYY-MM-DD format.");

                        return;
                    }

                    if ($parsed->startOfDay()->isFuture()) {
                        $fail("The {$attribute} cannot be a future date.");
                    }
                },
            ],
            'location' => ['required', 'string', 'max:160'],
            'details_information' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
