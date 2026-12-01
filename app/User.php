<?php

namespace App;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property int|null $role_id
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 1;
    public const ROLE_USER = 2;

    protected $fillable = ['name', 'email', 'password', 'remember_token', 'role_id'];

    protected $hidden = ['password', 'remember_token'];

    /**
     * Hash non-empty passwords automatically when assigned.
     */
    public function setPasswordAttribute(?string $input): void
    {
        if ($input !== null && $input !== '') {
            $this->attributes['password'] = Hash::needsRehash($input) ? Hash::make($input) : $input;
        }
    }

    /**
     * Store null instead of an empty string for role_id.
     */
    public function setRoleIdAttribute($input): void
    {
        $this->attributes['role_id'] = $input ? (int) $input : null;
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function profiles()
    {
        return $this->hasMany(Profile::class, 'user_id');
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return (int) $this->role_id === self::ROLE_ADMIN;
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPassword($token));
    }
}
