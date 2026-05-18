<?php

namespace App\Jobs;

use App\Models\Task;
use App\Models\TaskLog;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class BatchTaskProcessor implements ShouldQueue
{
    use Batchable, InteractsWithQueue, Queueable, SerializesModels;
    
    protected $tasks;
    
    public function __construct($tasks)
    {
        $this->tasks = $tasks;
    }
    
    public function handle()
    {
        if ($this->batch()->cancelled()) {
            return;
        }
        
        foreach ($this->tasks as $task) {
            if ($this->batch()->cancelled()) {
                break;
            }
            
            ProcessTaskJob::dispatch($task);
            
            TaskLog::create([
                'task_id' => $task->id,
                'action' => 'batch_processed',
                'message' => 'Task processed in batch'
            ]);
        }
    }
}