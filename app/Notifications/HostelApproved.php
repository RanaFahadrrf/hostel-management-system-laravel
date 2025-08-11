<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class HostelApproved extends Notification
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
            'title' => 'Hostel Approved',
            'message' => 'Your hostel "' . $this->hostel->name . '" has been approved.',
            'hostel_id' => $this->hostel->id,
        ];
    }
}
