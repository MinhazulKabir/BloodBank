<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BloodGroup;
use App\Enums\DonorStatus;
use App\Policies\ProfilePolicy;
use App\Services\ImageUploadService;
use App\Support\HtmlSanitizer;
use Carbon\CarbonImmutable;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $profile_picture
 * @property string $name
 * @property string $phone_number
 * @property string|null $email
 * @property string|null $facebook_url
 * @property BloodGroup $blood_group
 * @property DonorStatus $status
 * @property string $last_donation
 * @property string $location
 * @property string|null $details_information
 */
#[UsePolicy(ProfilePolicy::class)]
#[Fillable([
    'user_id',
    'profile_picture',
    'name',
    'phone_number',
    'email',
    'facebook_url',
    'blood_group',
    'status',
    'last_donation',
    'location',
    'details_information',
])]
class Profile extends Model
{
    use HasFactory, SoftDeletes;

    protected $attributes = [
        'status' => DonorStatus::Available->value,
    ];

    protected function casts(): array
    {
        return [
            'blood_group' => BloodGroup::class,
            'status' => DonorStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Accept configured display format (d-m-Y), ISO date (Y-m-d), or DateTimeInterface;
     * format stored Y-m-d date consistently for display.
     */
    protected function lastDonation(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value): string {
                if (! $value || str_starts_with((string) $value, '0000-00-00')) {
                    return '';
                }

                $parsed = self::parseStrictDate(substr((string) $value, 0, 10), ['Y-m-d']);

                return $parsed?->format((string) config('bloodbank.date_format', 'd-m-Y')) ?? (string) $value;
            },
            set: function (mixed $value): ?string {
                if ($value === null || trim((string) $value) === '') {
                    return null;
                }

                if ($value instanceof DateTimeInterface) {
                    return $value->format('Y-m-d');
                }

                $displayFormat = (string) config('bloodbank.date_format', 'd-m-Y');
                $parsed = self::parseStrictDate(trim((string) $value), [$displayFormat, 'Y-m-d']);

                return $parsed?->format('Y-m-d');
            },
        );
    }

    /**
     * ISO-formatted date string (YYYY-MM-DD) for HTML5 <input type="date"> fields.
     */
    protected function lastDonationInput(): Attribute
    {
        return Attribute::get(function (): string {
            $raw = $this->attributes['last_donation'] ?? null;
            if (! $raw || str_starts_with((string) $raw, '0000-00-00')) {
                return '';
            }

            return substr((string) $raw, 0, 10);
        });
    }

    #[Scope]
    protected function available(Builder $query): void
    {
        $query->where('status', DonorStatus::Available->value);
    }

    #[Scope]
    protected function eligible(Builder $query): void
    {
        $cutoff = now()->subDays((int) config('bloodbank.recovery_days', 90))->toDateString();

        $query->where(function (Builder $q) use ($cutoff): void {
            $q->whereNull('last_donation')
                ->orWhereDate('last_donation', '<=', $cutoff);
        });
    }

    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }
    }

    #[Scope]
    protected function filter(Builder $query, array $filters): void
    {
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $bloodMatch = BloodGroup::fromSearch($search);
            $pattern = '%' . $search . '%';

            $query->where(function (Builder $q) use ($pattern, $bloodMatch): void {
                $q->whereLike('location', $pattern)
                    ->orWhereLike('name', $pattern)
                    ->orWhereLike('phone_number', $pattern)
                    ->orWhereLike('blood_group', $pattern);

                if ($bloodMatch !== null) {
                    $q->orWhere('blood_group', $bloodMatch->value);
                }
            });
        }

        $bloodGroup = BloodGroup::tryFrom(trim((string) ($filters['blood_group'] ?? '')));
        if ($bloodGroup !== null) {
            $query->where('blood_group', $bloodGroup->value);
        }

        $status = DonorStatus::tryFrom(strtolower(trim((string) ($filters['status'] ?? ''))));
        if ($status !== null) {
            $query->where('status', $status->value);
        }

        if (! empty($filters['eligible'])) {
            $query->eligible();
        }
    }

    /**
     * Return available donor counts keyed by every blood group code in one query.
     *
     * @return array<string, int>
     */
    public static function availableCountsByBloodGroup(): array
    {
        $counts = array_fill_keys(BloodGroup::values(), 0);

        $rows = static::query()
            ->available()
            ->select('blood_group', DB::raw('COUNT(*) as total'))
            ->groupBy('blood_group')
            ->get();

        foreach ($rows as $row) {
            $key = $row->blood_group instanceof BloodGroup
                ? $row->blood_group->value
                : (string) $row->blood_group;

            if (array_key_exists($key, $counts)) {
                $counts[$key] = (int) $row->total;
            }
        }

        return $counts;
    }

    /**
     * Parse a calendar date strictly against the given formats without silent date overflow.
     *
     * @param  list<string>  $formats
     */
    public static function parseStrictDate(string $value, array $formats): ?CarbonImmutable
    {
        foreach ($formats as $format) {
            $dt = DateTimeImmutable::createFromFormat('!' . $format, $value);
            $errors = DateTimeImmutable::getLastErrors();
            if ($dt !== false && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0)) && $dt->format($format) === $value) {
                return CarbonImmutable::instance($dt);
            }
        }

        return null;
    }

    protected function formattedBloodGroup(): Attribute
    {
        return Attribute::get(fn (): string => BloodGroup::format($this->blood_group));
    }

    protected function isAvailable(): Attribute
    {
        return Attribute::get(fn (): bool => $this->status === DonorStatus::Available);
    }

    protected function isEligibleToDonate(): Attribute
    {
        return Attribute::get(function (): bool {
            $raw = $this->attributes['last_donation'] ?? null;
            if (! $raw || str_starts_with((string) $raw, '0000-00-00')) {
                return true;
            }

            $date = self::parseStrictDate(substr((string) $raw, 0, 10), ['Y-m-d']);
            if ($date === null) {
                return true;
            }

            if ($date->isFuture()) {
                return false;
            }

            return $date->startOfDay()->diffInDays(now()->startOfDay()) >= (int) config('bloodbank.recovery_days', 90);
        });
    }

    protected function pictureUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => ImageUploadService::publicUrl($this->profile_picture, false));
    }

    protected function thumbUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => ImageUploadService::publicUrl($this->profile_picture, true));
    }

    protected function safeFacebookUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => HtmlSanitizer::sanitizeUrl($this->facebook_url));
    }

    protected function safeDetailsHtml(): Attribute
    {
        return Attribute::get(fn (): string => HtmlSanitizer::sanitize($this->details_information));
    }
}
