<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SandboxStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    protected $sandbox;

    public function __construct($sandbox)
    {
        $this->sandbox = $sandbox;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Update Status IFEST #15 - Sandbox')
            ->view('emails.sandbox-status-updated', [
                'user'        => $notifiable,
                'sandbox'     => $this->sandbox,
                'status'      => $this->sandbox->status,
                'status_note' => $this->sandbox->status_note,
            ]);
    }
}
