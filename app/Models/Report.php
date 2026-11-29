<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'uploaded_by',
        'filename',
        'original_name',
        'password',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * The user who uploaded the file, including deleted accounts.
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by')->withTrashed();
    }
}
