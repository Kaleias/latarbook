<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewBookingRequest extends Notification
{
    use Queueable;

    public $bookingRequest;

    // We pass the request data into the constructor
    public function __construct($bookingRequest)
    {
        $this->bookingRequest = $bookingRequest;
    }

    // Tell Laravel to save this to the database
    public function via($notifiable)
    {
        return ['database'];
    }

    // The data that gets saved
    public function toArray($notifiable)
    {
        return [
            'title' => 'New Booking Request',
            'message' => auth()->user()->name . ' requested ' . $this->bookingRequest->room->name,
            'link' => route('admin.requests.index'), // Where they go when clicking it
        ];
    }
}