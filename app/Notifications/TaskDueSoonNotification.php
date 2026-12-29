<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Fired 24 hours before a task's due date (via ScheduledReminderCommand).
 */
class TaskDueSoonNotification extends Notification
{
    public function __construct(
        public readonly Task $task,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'task_id' => $this->task->getKey(),
            'title' => $this->task->title,
            'project_id' => $this->task->project_id,
            'due_date' => optional($this->task->due_date)->toDateString(),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('یادآوری وظیفه: '.$this->task->title)
            ->line('وظیفه «'.$this->task->title.'»  ۲۴ ساعت دیگر موعد مقرر دارد.')
            ->action('مشاهده وظیفه', url(route('projects.tasks.show', ['project' => $this->task->project_id, 'task' => $this->task->getKey()])));
    }
}
