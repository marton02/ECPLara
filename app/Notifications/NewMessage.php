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
    public $locale;

    /**
     * Create a new notification instance.
     */
    public function __construct($sender,$subject,$message,$locale)
    {
        $this->sender=$sender;
        $this->subject=$subject;
        $this->message=$message;
        $this->locale=$locale;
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
        if($this->locale == "hu"){
            return (new MailMessage)
                ->replyTo($this->sender->email,$this->sender->name)
                ->subject("[".env("APP_NAME")."] - ".$this->subject)
                ->line("Az EasyCoverPro weboldaltól új üzenet érkezett, mely részleteit alább láthatja:")
                ->line("Feladó neve: ".$this->sender->name)
                ->line("Feladó email címe: ".$this->sender->email)
                ->line("Feladó telefonszáma: ".$this->sender->phone)
                ->line("Üzenet tárgya: ".$this->subject)
                ->line("Üzenet: ".$this->message)
                ->line("A feladónak közvetlenül tud válaszolni, ha erre a levélre küld egy válasz emailt.");
        }else{
            return (new MailMessage)
                ->replyTo($this->sender->email,$this->sender->name)
                ->subject("[".env("APP_NAME")."] - ".$this->subject)
                ->line("A new message has been received from the EasyCoverPro website, the details of which can be seen below:")
                ->line("Sender's name: ".$this->sender->name)
                ->line("Sender's email address: ".$this->sender->email)
                ->line("Sender's phone number: ".$this->sender->phone)
                ->line("Subject: ".$this->subject)
                ->line("Message: ".$this->message)
                ->line("You can reply directly to the sender by sending a reply email to this letter.");
        }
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
