<?php

namespace App;

use App\Services\ImageUploadService;
use App\Support\BloodGroup;
use App\Support\HtmlSanitizer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $profile_picture
 * @property string $name
 * @property string $phone_number
 * @property string|null $email
 * @property string|null $faceebook_id
 * @property string $blood_group
 * @property string $status
 * @property string $last_donation
 * @property string $location
 * @property string|null $details_information
 */
class Profile extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_AVAILABLE = 'available';
    public const STATUS_UNAVAILABLE = 'unavailable';

    protected $fillable = [
        'user_id',
        'profile_picture',
        'name',
        'phone_number',
        'email',
        'faceebook_id',
        'blood_group',
        'status',
        'last_donation',
        'location',
        'details_information',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Accept configured display format (d-m-Y), ISO date (Y-m-d), or Carbon input.
     */
    public function setLastDonationAttribute($input): void
    {
        if ($input === null || $input === '') {
            $this->attributes['last_donation'] = null;
            return;
        }

        if ($input instanceof Carbon) {
            $this->attributes['last_donation'] = $input->format('Y-m-d');
            return;
        }

        $displayFormat = config('app.date_format', 'd-m-Y');
        foreach ([$displayFormat, 'Y-m-d'] as $format) {
            try {
                $this->attributes['last_donation'] = Carbon::createFromFormat($format, trim((string) $input))->format('Y-m-d');
                return;
            } catch (Throwable $e) {
                // Try next supported format.
            }
        }

        $this->attributes['last_donation'] = Carbon::parse((string) $input)->format('Y-m-d');
    }

    /**
     * Format stored Y-m-d date for admin date inputs and display.
     */
    public function getLastDonationAttribute($input): string
    {
        if (! $input || str_starts_with((string) $input, '0000-00-00')) {
            return '';
        }

        try {
            return Carbon::createFromFormat('Y-m-d', substr((string) $input, 0, 10))
                ->format(config('app.date_format', 'd-m-Y'));
        } catch (Throwable $e) {
            return (string) $input;
        }
    }

    public function setStatusAttribute(?string $value): void
    {
        $normalized = strtolower(trim((string) $value));
        $this->attributes['status'] = $normalized === self::STATUS_UNAVAILABLE
            ? self::STATUS_UNAVAILABLE
            : self::STATUS_AVAILABLE;
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->whereRaw('LOWER(status) = ?', [self::STATUS_AVAILABLE]);
    }

    /**
     * Restrict simple users to only see/manage their own donor profiles.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where('user_id', $user->id);
    }

    /**
     * Apply grouped donor search, blood group, and availability filters.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $normalizedBlood = BloodGroup::normalizeSearch($search);
            $query->where(function (Builder $q) use ($search, $normalizedBlood) {
                $q->where('location', 'LIKE', '%' . $search . '%')
                    ->orWhere('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('phone_number', 'LIKE', '%' . $search . '%')
                    ->orWhere('blood_group', 'LIKE', '%' . $search . '%');

                if ($normalizedBlood !== null) {
                    $q->orWhere('blood_group', $normalizedBlood);
                }
            });
        }

        $bloodGroup = trim((string) ($filters['blood_group'] ?? ''));
        if ($bloodGroup !== '' && array_key_exists($bloodGroup, BloodGroup::MAP)) {
            $query->where('blood_group', $bloodGroup);
        }

        $status = strtolower(trim((string) ($filters['status'] ?? '')));
        if (in_array($status, [self::STATUS_AVAILABLE, self::STATUS_UNAVAILABLE], true)) {
            $query->whereRaw('LOWER(status) = ?', [$status]);
        }

        return $query;
    }

    /**
     * Return available donor counts keyed by every blood group code in one query.
     *
     * @return array<string, int>
     */
    public static function availableCountsByBloodGroup(): array
    {
        $counts = array_fill_keys(BloodGroup::keys(), 0);

        $rows = static::query()
            ->available()
            ->select('blood_group', DB::raw('COUNT(*) as total'))
            ->groupBy('blood_group')
            ->pluck('total', 'blood_group');

        foreach ($rows as $group => $total) {
            if (array_key_exists($group, $counts)) {
                $counts[$group] = (int) $total;
            }
        }

        return $counts;
    }

    public function getFormattedBloodGroupAttribute(): string
    {
        return BloodGroup::format($this->blood_group);
    }

    public function getIsAvailableAttribute(): bool
    {
        return strtolower((string) $this->status) === self::STATUS_AVAILABLE;
    }

    public function getIsEligibleToDonateAttribute(): bool
    {
        $raw = $this->getRawOriginal('last_donation');
        if (! $raw || str_starts_with((string) $raw, '0000-00-00')) {
            return true;
        }

        try {
            return Carbon::parse($raw)->diffInDays(now()) >= 90;
        } catch (Throwable $e) {
            return true;
        }
    }

    public function getPictureUrlAttribute(): ?string
    {
        return ImageUploadService::publicUrl($this->profile_picture, false);
    }

    public function getThumbUrlAttribute(): ?string
    {
        return ImageUploadService::publicUrl($this->profile_picture, true);
    }

    public function getSafeFacebookUrlAttribute(): ?string
    {
        return HtmlSanitizer::sanitizeUrl($this->faceebook_id);
    }

    public function getSafeDetailsHtmlAttribute(): string
    {
        return HtmlSanitizer::sanitize($this->details_information);
    }
}
