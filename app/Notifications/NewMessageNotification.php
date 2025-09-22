<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewMessageNotification extends Notification
{

    protected $message;

    /**
     * Create a new notification instance.
     */
    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database']; // Only use database notifications for now
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $senderName = $this->message->sender->name;
        $propertyTitle = $this->message->property->title;
        
        return (new MailMessage)
                    ->subject("New Message from {$senderName}")
                    ->greeting("Hello {$notifiable->name}!")
                    ->line("You have received a new message from {$senderName} about the property: {$propertyTitle}")
                    ->line("Message: " . Str::limit($this->message->message, 100))
                    ->action('View Message', route('conversations.show', $this->message->conversation_id))
                    ->line('Thank you for using our platform!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message_id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'sender_id' => $this->message->sender_id,
            'sender_name' => $this->message->sender->name,
            'property_id' => $this->message->property_id,
            'property_title' => $this->message->property->title,
            'message_preview' => Str::limit($this->message->message, 100),
            'type' => 'new_message',
        ];
    }
}