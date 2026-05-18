<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class TaskAssignedNotification extends Notification
{
    use Queueable;
    
    protected $task;
    
    public function __construct(Task $task)
    {
        $this->task = $task;
    }
    
    public function via($notifiable)
    {
        return ['mail', 'database', 'broadcast'];
    }
    
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Task Assigned: ' . $this->task->title)
            ->line('You have been assigned a new task.')
            ->line('Task: ' . $this->task->title)
            ->line('Priority: ' . ucfirst($this->task->priority))
            ->line('Due Date: ' . ($this->task->due_date ? $this->task->due_date->format('Y-m-d H:i') : 'Not set'))
            ->action('View Task', url('/tasks/' . $this->task->id))
            ->line('Thank you for using our task management system!');
    }
    
    public function toDatabase($notifiable)
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'message' => 'New task assigned: ' . $this->task->title,
            'priority' => $this->task->priority
        ];
    }
    
    public function toBroadcast($notifiable)
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'message' => 'New task assigned: ' . $this->task->title
        ];
    }
}