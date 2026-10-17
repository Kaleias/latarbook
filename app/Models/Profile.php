<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone_number',
        'department',
        'email_notification',
        'meeting_alert',
        'report_alert',
        'language',
    ];

    protected $casts = [
        'email_notification' => 'boolean',
        'meeting_alert' => 'boolean',
        'report_alert' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
