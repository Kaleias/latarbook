<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RequestProcessed extends Notification
{
    use Queueable;

    public $req;
    public $action;

    public function __construct($req, $action)
    {
        $this->req = $req;
        $this->action = $action;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Request ' . ucfirst($this->action),
            'message' => 'Your request for ' . $this->req->title . ' was ' . $this->action . '.',
            'link' => route('staff.rooms'), // Send them back to the rooms page
        ];
    }
}