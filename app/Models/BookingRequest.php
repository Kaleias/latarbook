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
        'admin_note'
    ];
}
