<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UpcomingTaskNotification extends Notification
{
    use Queueable;

    protected $task;

    /**
     * Create a new notification instance.
     */
    public function __construct($task)
    {
        $this->task = $task;
    }

    /**
     * Get the notification's delivery channels.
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
            ->subject('تنبيه مهم: موعد مهمتك يقترب')
            ->greeting('مرحباً عزيزي الطالب،')
            ->line('نود إعلامك بأن موعد إحدى مهامك يقترب خلال الساعات القادمة.')
            ->line('تفاصيل المهمة:')
            ->line('• العنوان: ' . $this->task->subject)
            ->line('• موعد البدء: ' . $this->task->start_at->format('Y-m-d H:i'))
            ->action('عرض المهمة', url('/tasks/' . $this->task->id))
            ->line('يرجى التأكد من مراجعة المهمة والاستعداد لها.')
            ->salutation('مع التحية، فريق منصة المهام');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [];
    }
}
