<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    // Allow mass assignment for these columns
    protected $fillable = [
        'user_id',
        'phone_number',
        'department',
        'email_notification',
        'meeting_alert',
        'report_alert',
        'language',
    ];

    // Cast booleans so they return true/false instead of 1/0
    protected $casts = [
        'email_notification' => 'boolean',
        'meeting_alert' => 'boolean',
        'report_alert' => 'boolean',
    ];

    // Relationship back to the User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}