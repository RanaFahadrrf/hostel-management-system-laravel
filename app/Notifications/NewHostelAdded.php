<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Hosteldetail;

class NewHostelAdded extends Notification
{
  use Queueable;

    protected $hostel;

    public function __construct(Hosteldetail $hostel)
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
            'title' => 'Hostel Added',
            'message' => 'New Hostel "' . $this->hostel->name . '" has been Added.',
            'hostel_id' => $this->hostel->id,
        ];
    }
}
