<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WorkshopStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    protected $workshop;

    public function __construct($workshop)
    {
        $this->workshop = $workshop;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Update Status IFEST #14 - Workshop')
            ->view('emails.workshop-status-updated', [
                'user'        => $notifiable,
                'workshop'    => $this->workshop,
                'status'      => $this->workshop->status,
                'status_note' => $this->workshop->status_note,
            ]);
    }
}
