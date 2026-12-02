<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\SerializesModels;

class UserBaruNotification extends Notification implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new notification instance.
     */
    public function __construct(public User $userBaru)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pelanggan Baru Roti Wonosari')
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Ada Pelanggan Baru')
            ->line('Nama : '.$this->userBaru->name)
            ->line('Email : '.$this->userBaru->email)
            ->line('Pendaftaran Customer berhasil')
            ->action('Buka Dashboard', url('/dashboard'))
            ->line('Thank you');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'user_id' => $this->userBaru->id,
            'nama' => $this->userBaru->name,
            'email' => $this->userBaru->email,
            'pesan' => 'Pelanggan baru mendaftar: '.$this->userBaru->name.' ('.$this->userBaru->email.')',
        ];
    }
}
