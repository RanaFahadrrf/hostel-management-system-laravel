<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class HostelRejected extends Notification
{
    use Queueable;

    protected $hostel;

    public function __construct($hostel)
    {
        $this->hostel = $hostel;
    }

    public function via($notifiable)
    {
        return ['database']; // Store in DB
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Hostel Rejected',
            'message' => 'Your hostel "' . $this->hostel->name . '" has been rejected.',
            'hostel_id' => $this->hostel->id,
        ];
    }
}
