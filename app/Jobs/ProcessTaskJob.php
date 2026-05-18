<?php

namespace App\Jobs;

use App\Models\Task;
use App\Models\TaskLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessTaskJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    public $timeout = 300;
    public $tries = 3;

    protected $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function handle()
    {
        try {
            $this->task->update(['status' => 'processing']);
            
            TaskLog::create([
                'task_id' => $this->task->id,
                'action' => 'processing_started',
                'message' => 'Task processing started'
            ]);

            // Simulate task processing
            sleep(2);
            
            // Here you can implement actual task logic
            $result = $this->executeTaskLogic();
            
            $this->task->markAsCompleted();
            
            TaskLog::create([
                'task_id' => $this->task->id,
                'action' => 'processing_completed',
                'message' => 'Task completed successfully',
                'details' => ['result' => $result]
            ]);
            
        } catch (\Exception $e) {
            $this->task->incrementAttempts();
            
            TaskLog::create([
                'task_id' => $this->task->id,
                'action' => 'processing_failed',
                'message' => $e->getMessage(),
                'details' => ['trace' => $e->getTraceAsString()]
            ]);
            
            if ($this->task->attempts < $this->task->max_attempts) {
                $this->release(60); // Retry after 60 seconds
            }
            
            throw $e;
        }
    }

    private function executeTaskLogic()
    {
        // Custom task logic here
        return [
            'status' => 'success',
            'processed_at' => now()->toDateTimeString(),
            'task_title' => $this->task->title
        ];
    }
}