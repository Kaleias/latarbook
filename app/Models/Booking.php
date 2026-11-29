<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id', 'user_id', 'title', 'start_time', 'end_time',
        'attendees', 'chairperson', 'booked_by', 'department',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    /**
     * The room, including deleted rooms (so history still shows the room name).
     */
    public function room()
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }

    /**
     * The user, including deleted accounts (so history still shows who booked).
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}
