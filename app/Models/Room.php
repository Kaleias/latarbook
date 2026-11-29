<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'floor',
        'capacity',
        'image',
        'status',
        'amenities',
        'bookings_today',
    ];

    protected $casts = [
        'amenities' => 'array',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * A unique color per room for the weekly schedule, keyed by room ID.
     *
     * Each room starts from the palette (picked by its ID). If that color is already taken,
     * its RGB values are shifted until it is unique. Rooms not in the list (deleted rooms) use grey.
     *
     * @return array<int, string>
     */
    public static function scheduleColors(): array
    {
        $palette = ['#38bdf8', '#f472b6', '#a78bfa', '#fb923c', '#22C55E', '#EAB308', '#ef4444', '#14b8a6'];
        $colors = [];

        foreach (static::orderBy('id')->get(['id']) as $room) {
            $baseColor = $palette[$room->id % count($palette)];
            $color = $baseColor;
            $attempt = 0;

            while (in_array($color, $colors, true)) {
                $attempt++;
                $shift = $attempt * 15;
                [$red, $green, $blue] = sscanf($baseColor, '#%02x%02x%02x');
                $color = sprintf('#%02x%02x%02x', ($red + $shift) % 255, ($green + $shift) % 255, ($blue + $shift) % 255);
            }

            $colors[$room->id] = $color;
        }

        return $colors;
    }
}
