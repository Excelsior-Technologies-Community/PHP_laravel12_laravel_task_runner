<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Services\TaskAnalyticsService;
use App\Jobs\ProcessTaskJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Validator;

class TaskApiController extends Controller
{
    protected $analytics;
    
    public function __construct(TaskAnalyticsService $analytics)
    {
        $this->analytics = $analytics;
    }
    
    public function index(Request $request)
    {
        $query = Task::with(['assignee', 'logs']);
        
        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by priority
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }
        
        // Search by title
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        
        return response()->json($query->paginate($request->get('per_page', 15)));
    }
    
    public function bulkStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tasks' => 'required|array',
            'tasks.*.title' => 'required|string|max:255',
            'tasks.*.priority' => 'in:low,medium,high,urgent'
        ]);
        
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        
        $createdTasks = [];
        foreach ($request->tasks as $taskData) {
            $createdTasks[] = Task::create($taskData);
        }
        
        return response()->json([
            'message' => count($createdTasks) . ' tasks created successfully',
            'tasks' => $createdTasks
        ], 201);
    }
    
    public function bulkProcess(Request $request)
    {
        $taskIds = $request->input('task_ids', []);
        $tasks = Task::whereIn('id', $taskIds)->get();
        
        $batch = Bus::batch([])->dispatch();
        
        foreach ($tasks as $task) {
            $batch->add(new ProcessTaskJob($task));
        }
        
        return response()->json([
            'message' => 'Batch processing started',
            'batch_id' => $batch->id,
            'total_tasks' => $tasks->count()
        ]);
    }
    
    public function getAnalytics()
    {
        return response()->json([
            'completion_trends' => $this->analytics->getTaskCompletionTrends(),
            'average_completion_time' => $this->analytics->getAverageCompletionTime(),
            'performance_by_priority' => $this->analytics->getTaskPerformanceByPriority(),
            'efficiency_report' => $this->analytics->generateEfficiencyReport(),
            'user_workload' => $this->analytics->getUserWorkload()
        ]);
    }
    
    public function getStatistics()
    {
        $stats = [
            'overview' => [
                'total' => Task::count(),
                'completed' => Task::where('status', 'completed')->count(),
                'pending' => Task::where('status', 'pending')->count(),
                'in_progress' => Task::where('status', 'processing')->count(),
                'failed' => Task::where('status', 'failed')->count()
            ],
            'priorities' => [
                'urgent' => Task::where('priority', 'urgent')->count(),
                'high' => Task::where('priority', 'high')->count(),
                'medium' => Task::where('priority', 'medium')->count(),
                'low' => Task::where('priority', 'low')->count()
            ],
            'completion_rate' => $this->analytics->calculateSuccessRate(),
            'overdue_tasks' => Task::where('status', 'pending')
                ->where('due_date', '<', now())
                ->count()
        ];
        
        return response()->json($stats);
    }
}