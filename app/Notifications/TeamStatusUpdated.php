<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeamStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    protected $team;

    public function __construct($team)
    {
        $this->team = $team;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Update Status Tim IFEST #14 - ' . strtoupper($this->team->competition))
            ->view('emails.team-status-updated', [
                'user'        => $notifiable,
                'team'        => $this->team,
                'status'      => $this->team->status,
                'status_note' => $this->team->status_note,
                'competition' => $this->team->competition
            ]);
    }
}
