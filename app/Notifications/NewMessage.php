<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMessage extends Notification
{
    use Queueable;

    private $sender,$subject,$message;

    /**
     * Create a new notification instance.
     */
    public function __construct($sender,$subject,$message)
    {
        $this->sender=$sender;
        $this->subject=$subject;
        $this->message=$message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->replyTo($this->sender->email,$this->sender->name)
            ->subject("[".env("APP_NAME")."] - ".$this->subject)
            ->line("Az EasyCoverPro weboldalra új üzenet érkezett, mely részleteit alább láthatja:")
            ->line("Feladó neve: ".$this->sender->name)
            ->line("Feladó email címe: ".$this->sender->email)
            ->line("Feladó telefonszáma: ".$this->sender->phone)
            ->line("Üzenet tárgya: ".$this->subject)
            ->line("Üzenet: ".$this->message)
            ->line("A feladónak közvetlenül tud válaszolni, ha erre a levélre küld egy válasz emailt.");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
