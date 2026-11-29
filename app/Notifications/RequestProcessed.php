<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class RequestProcessed extends Notification
{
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
        $verdict = $this->action === 'approve' ? 'approved' : 'rejected';

        $message = 'Your request for '.$this->req->title.' was '.$verdict.'.';
        if ($verdict === 'rejected' && $this->req->admin_note) {
            $message .= ' Reason: '.$this->req->admin_note;
        }

        return [
            'title' => 'Request '.ucfirst($verdict),
            'message' => $message,
            'link' => route('staff.requests.index'),
        ];
    }
}
