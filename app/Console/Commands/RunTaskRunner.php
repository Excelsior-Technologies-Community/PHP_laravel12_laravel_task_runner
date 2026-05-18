<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Jobs\ProcessTaskJob;
use Illuminate\Console\Command;

class RunTaskRunner extends Command
{
    protected $signature = 'task-runner:run {--limit=10} {--priority=high}';
    protected $description = 'Run pending tasks';

    public function handle()
    {
        $priority = $this->option('priority');
        $limit = $this->option('limit');
        
        $priorityOrder = ['urgent' => 1, 'high' => 2, 'medium' => 3, 'low' => 4];
        
        $tasks = Task::where('status', 'pending')
            ->orderByRaw('FIELD(priority, "urgent", "high", "medium", "low")')
            ->orderBy('due_date')
            ->limit($limit)
            ->get();
        
        $this->info("Found {$tasks->count()} tasks to process");
        
        foreach ($tasks as $task) {
            $this->info("Processing task: {$task->title}");
            ProcessTaskJob::dispatch($task);
        }
        
        return Command::SUCCESS;
    }
}
