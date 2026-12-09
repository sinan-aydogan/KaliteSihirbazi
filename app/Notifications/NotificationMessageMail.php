<?php

namespace App\Notifications;

use App\Models\Notification\NotificationRecipient;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotificationMessageMail extends Notification
{
    public function __construct(public NotificationRecipient $recipient) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = $this->recipient->message;

        $mail = (new MailMessage)
            ->subject($message->title)
            ->greeting('Merhaba '.$notifiable->name.',');

        if ($message->sender) {
            $mail->line($message->sender->name.' size bir bildirim gönderdi.');
        }

        $mail->line('**'.$message->title.'**');

        foreach (preg_split('/\R{2,}/', (string) $message->body) as $paragraph) {
            if (trim($paragraph) !== '') {
                $mail->line(trim($paragraph));
            }
        }

        if ($message->expectsResponse()) {
            $options = collect($message->response_options)->pluck('label')->implode(' / ');
            $mail->line('Bu bildirim yanıtınızı bekliyor: '.$options);
        } elseif ($message->requires_acknowledgement) {
            $mail->line('Bu bildirimi okuduğunuzu onaylamanız bekleniyor.');
        }

        if ($message->response_deadline) {
            $mail->line('Son yanıt tarihi: '.$message->response_deadline->format('d.m.Y H:i'));
        }

        return $mail
            ->action('Bildirimi Aç', route('notification.show', $this->recipient))
            ->salutation('Kalite Sihirbazı');
    }
}
