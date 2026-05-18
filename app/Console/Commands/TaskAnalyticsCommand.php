<?php

namespace App\Console\Commands;

use App\Services\TaskAnalyticsService;
use Illuminate\Console\Command;

class TaskAnalyticsCommand extends Command
{
    protected $signature = 'task:analytics {--format=table} {--days=30}';
    protected $description = 'Display task analytics and reports';
    
    protected $analytics;
    
    public function __construct(TaskAnalyticsService $analytics)
    {
        parent::__construct();
        $this->analytics = $analytics;
    }
    
    public function handle()
    {
        $this->info('📊 Task Analytics Report');
        $this->info('=======================');
        
        $this->table(
            ['Metric', 'Value'],
            [
                ['Total Tasks', \App\Models\Task::count()],
                ['Completion Rate', round($this->analytics->calculateSuccessRate(), 2) . '%'],
                ['Avg Completion Time', round($this->analytics->getAverageCompletionTime(), 2) . ' minutes'],
                ['Pending Tasks', \App\Models\Task::where('status', 'pending')->count()],
                ['Overdue Tasks', \App\Models\Task::where('status', 'pending')->where('due_date', '<', now())->count()]
            ]
        );
        
        $this->newLine();
        $this->info('Performance by Priority:');
        $performance = $this->analytics->getTaskPerformanceByPriority();
        $this->table(['Priority', 'Total Tasks', 'Avg Completion Time (min)'], $performance->toArray());
        
        return Command::SUCCESS;
    }
}