<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BloodGroup;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string|null $phone
 * @property string|null $email
 * @property BloodGroup|null $blood_group
 * @property string $subject
 * @property string $message
 * @property bool $is_read
 */
#[Fillable(['name', 'phone', 'email', 'blood_group', 'subject', 'message', 'is_read'])]
class ContactMessage extends Model
{
    protected $attributes = [
        'is_read' => false,
    ];

    protected function casts(): array
    {
        return [
            'blood_group' => BloodGroup::class,
            'is_read' => 'boolean',
        ];
    }

    protected function formattedBloodGroup(): Attribute
    {
        return Attribute::get(fn (): string => BloodGroup::format($this->blood_group));
    }
}
