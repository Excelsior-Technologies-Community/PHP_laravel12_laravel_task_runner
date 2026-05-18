<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskRecurrence extends Model
{
    protected $fillable = [
        'task_id', 'frequency', 'interval', 'repeat_until',
        'repeat_count', 'weekdays', 'monthly_type'
    ];
    
    protected $casts = [
        'weekdays' => 'array',
        'repeat_until' => 'datetime'
    ];
    
    const FREQUENCY_DAILY = 'daily';
    const FREQUENCY_WEEKLY = 'weekly';
    const FREQUENCY_MONTHLY = 'monthly';
    const FREQUENCY_YEARLY = 'yearly';
    
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
    
    public function generateNextOccurrence()
    {
        $lastTask = $this->task;
        $nextDueDate = $this->calculateNextDate($lastTask->due_date);
        
        return Task::create([
            'title' => $lastTask->title,
            'description' => $lastTask->description,
            'priority' => $lastTask->priority,
            'due_date' => $nextDueDate,
            'assigned_to' => $lastTask->assigned_to,
            'metadata' => array_merge($lastTask->metadata ?? [], ['recurrence_id' => $this->id])
        ]);
    }
    
    private function calculateNextDate($lastDate)
    {
        $date = \Carbon\Carbon::parse($lastDate);
        
        switch ($this->frequency) {
            case self::FREQUENCY_DAILY:
                $date->addDays($this->interval ?? 1);
                break;
            case self::FREQUENCY_WEEKLY:
                $date->addWeeks($this->interval ?? 1);
                break;
            case self::FREQUENCY_MONTHLY:
                $date->addMonths($this->interval ?? 1);
                break;
            case self::FREQUENCY_YEARLY:
                $date->addYears($this->interval ?? 1);
                break;
        }
        
        return $date;
    }
}