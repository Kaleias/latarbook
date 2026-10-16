<?php

namespace App\Models;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'room_id', 'user_id', 'title', 'start_time', 'end_time',
        'attendees', 'chairperson', 'booked_by', 'department',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
    

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
