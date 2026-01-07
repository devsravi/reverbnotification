<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\Channel;

class DatabaseNotification extends Notification
{
    use Queueable;

    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function via($notifiable): array
    {
        return ['database', 'broadcast'];
    }

    /* ---------------- DATABASE ---------------- */
    public function toDatabase($notifiable): array
    {
        return [
            'title' => $this->data['title'],
            'message' => $this->data['message'],
            'time' => now()->toDateTimeString(),
        ];
    }

    /* ---------------- REVERB / BROADCAST ---------------- */
    public function toBroadcast($notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'title' => $this->data['title'],
            'message' => $this->data['message'],
            'time' => now()->toDateTimeString(),
        ]);
    }

    /* ---------------- CHANNEL ---------------- */
    public function broadcastOn(): Channel
    {
        return new Channel('notifications');
    }


    public function broadcastAs(): string
    {
        return 'notification.sent';
    }
}
