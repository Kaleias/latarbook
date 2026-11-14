<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Notifications\Notification;

class MeetingAlert extends Notification
{
    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        // Dynamically link based on role
        $route = $notifiable->role === 'admin' ? 'admin.schedules' : 'staff.schedules';

        return [
            'booking_id' => $this->booking->id,
            'title' => 'Meeting Starting Soon',
            'message' => 'Your meeting "' . $this->booking->title . '" starts in 15 minutes!',
            'link' => route($route),
        ];
    }
}