<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewBookingRequest extends Notification
{
    use Queueable;

    public $bookingRequest;
    public $staffName;

    public function __construct($bookingRequest, $staffName)
    {
        $this->bookingRequest = $bookingRequest;
        $this->staffName = $staffName;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        // Notice the ?-> before name. This stops the crash if the room is missing.
        $roomName = $this->bookingRequest->room?->name ?? 'Unknown Room';

        return [
            'title' => 'New Booking Request',
            'message' => $this->staffName . ' requested ' . $roomName,
            'link' => route('admin.requests.index'),
        ];
    }
}