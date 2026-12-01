<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $blood_group
 * @property string $subject
 * @property string $message
 * @property bool $is_read
 */
class ContactMessage extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'blood_group', 'subject', 'message', 'is_read'];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}
