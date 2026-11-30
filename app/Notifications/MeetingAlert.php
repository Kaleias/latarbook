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

    /**
     * Sent to the bell menu, unless the user switched "Meeting alert" off in Notification Settings.
     * Users without saved settings get alerts (the setting defaults to on).
     *
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return $notifiable->profile?->meeting_alert === false ? [] : ['database'];
    }

    public function toArray($notifiable)
    {
        // Dynamically link based on role
        $route = $notifiable->role === 'admin' ? 'admin.schedules' : 'staff.schedules';

        return [
            'booking_id' => $this->booking->id,
            'title' => 'Meeting Starting Soon',
            'message' => 'Your meeting "'.$this->booking->title.'" starts in 15 minutes!',
            'link' => route($route),
        ];
    }
}
