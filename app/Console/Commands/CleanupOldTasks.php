<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class CleanupOldTasks extends Command
{
    protected $signature = 'task:cleanup {--days=30} {--force}';
    protected $description = 'Clean up old completed and failed tasks';
    
    public function handle()
    {
        $days = $this->option('days');
        $dateThreshold = now()->subDays($days);
        
        $tasksToDelete = Task::where('status', 'completed')
            ->where('completed_at', '<', $dateThreshold);
            
        $count = $tasksToDelete->count();
        
        if ($count === 0) {
            $this->info("No tasks older than {$days} days found.");
            return Command::SUCCESS;
        }
        
        if ($this->option('force') || $this->confirm("Delete {$count} tasks older than {$days} days?")) {
            $tasksToDelete->delete();
            $this->info("Successfully deleted {$count} tasks.");
        }
        
        return Command::SUCCESS;
    }
}