<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Post;

class PostApproved extends Notification
{
    use Queueable;

    protected $post;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        $this->post = $post;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the array representation of the notification for database storage.
     * 
     * @param mixed $notifiable
     * @return array
     */

    public function toDatabase($notifiable)
    {
        return [
            'post_id' => $this->post->id,
            'title' => $this->post->title,
            'body' => $this->post->body,
            'message' => 'Your post titled '{$this->post->title}' has been approved.'
        ];
    }

    /**
     * Get the mail representation of the notification.
     */

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('your Post Has Been Approved')
            ->greeting('Hello!' . $notifiable->name . ',')
            ->line("Good news! Your Post titled '{$this->post->title}' has been approved by the admin.")
            ->line('Post Content Preview:')
            ->line($this->post->body)
            ->action('View Post', url('/posts/'))
            ->line('Thank you for contributing');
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
