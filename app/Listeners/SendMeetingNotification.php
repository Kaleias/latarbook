<?php

namespace App\Listeners;

use App\Events\MeetingStartingSoon;
use Illuminate\Support\Facades\Notification;
use App\Notifications\MeetingAlert;

class SendMeetingNotification
{
    public function handle(MeetingStartingSoon $event)
    {
        // Get the user who booked it
        $user = $event->booking->user; 
        
        if ($user) {
            // Send the notification to the user
            $user->notify(new MeetingAlert($event->booking));
        }
    }
}