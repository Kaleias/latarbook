<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'department', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * How long a notification stays in the bell menu after it has been read.
     */
    public const READ_NOTIFICATION_LIFETIME_MINUTES = 10;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * Notifications shown in the bell menu: every unread one, plus read ones until
     * READ_NOTIFICATION_LIFETIME_MINUTES have passed since they were read.
     */
    public function menuNotifications(): MorphMany
    {
        return $this->notifications()->where(function ($query) {
            $query->whereNull('read_at')
                ->orWhere('read_at', '>', now()->subMinutes(self::READ_NOTIFICATION_LIFETIME_MINUTES));
        });
    }
}
