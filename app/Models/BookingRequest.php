<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingRequest extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'title',
        'start_time',
        'end_time',
        'attendees',
        'department',
        'reason',
        'status',
        'admin_note',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    /**
     * The user, including deleted accounts (so history still shows who booked).
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * The room, including deleted rooms (so history still shows the room name).
     */
    public function room()
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }
}
