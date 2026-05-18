<?php

namespace App\Services;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TaskAnalyticsService
{
    public function getTaskCompletionTrends($days = 30)
    {
        return Task::where('status', 'completed')
            ->where('completed_at', '>=', Carbon::now()->subDays($days))
            ->select(DB::raw('DATE(completed_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
    
    public function getAverageCompletionTime()
    {
        return Task::where('status', 'completed')
            ->whereNotNull('completed_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(MINUTE, created_at, completed_at)) as avg_minutes'))
            ->value('avg_minutes');
    }
    
    public function getTaskPerformanceByPriority()
    {
        return Task::where('status', 'completed')
            ->select('priority', DB::raw('count(*) as total'), DB::raw('AVG(TIMESTAMPDIFF(MINUTE, created_at, completed_at)) as avg_completion_time'))
            ->groupBy('priority')
            ->get();
    }
    
    public function getUserWorkload($userId = null)
    {
        $query = Task::where('status', 'pending')
            ->where('due_date', '<=', Carbon::now()->addDays(7));
            
        if ($userId) {
            $query->where('assigned_to', $userId);
        }
        
        return [
            'pending_tasks' => $query->count(),
            'high_priority' => (clone $query)->where('priority', 'urgent')->count(),
            'overdue_tasks' => Task::where('status', 'pending')
                ->where('due_date', '<', Carbon::now())
                ->count()
        ];
    }
    
    public function generateEfficiencyReport()
    {
        return [
            'total_tasks_completed' => Task::where('status', 'completed')->count(),
            'success_rate' => $this->calculateSuccessRate(),
            'average_completion_time' => $this->getAverageCompletionTime(),
            'tasks_by_status' => Task::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get(),
            'most_productive_hours' => $this->getMostProductiveHours()
        ];
    }
    
    private function calculateSuccessRate()
    {
        $total = Task::count();
        $completed = Task::where('status', 'completed')->count();
        
        return $total > 0 ? ($completed / $total) * 100 : 0;
    }
    
    private function getMostProductiveHours()
    {
        return Task::where('status', 'completed')
            ->select(DB::raw('HOUR(completed_at) as hour'), DB::raw('count(*) as count'))
            ->groupBy('hour')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();
    }
}