<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskLog;
use App\Jobs\ProcessTaskJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('assignee', 'logs')->paginate(20);
        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $task = Task::create($request->all());
        
        TaskLog::create([
            'task_id' => $task->id,
            'action' => 'created',
            'message' => 'Task created successfully'
        ]);

        return response()->json($task, 201);
    }

    public function show(Task $task)
    {
        return response()->json($task->load('assignee', 'logs'));
    }

    public function update(Request $request, Task $task)
    {
        $task->update($request->all());
        
        TaskLog::create([
            'task_id' => $task->id,
            'action' => 'updated',
            'message' => 'Task updated'
        ]);

        return response()->json($task);
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(null, 204);
    }

    public function run(Task $task)
    {
        ProcessTaskJob::dispatch($task);
        
        return response()->json([
            'message' => 'Task queued for processing',
            'task_id' => $task->id
        ]);
    }

    public function getStats()
    {
        $stats = [
            'total' => Task::count(),
            'pending' => Task::where('status', 'pending')->count(),
            'processing' => Task::where('status', 'processing')->count(),
            'completed' => Task::where('status', 'completed')->count(),
            'failed' => Task::where('status', 'failed')->count(),
            'by_priority' => [
                'urgent' => Task::where('priority', 'urgent')->count(),
                'high' => Task::where('priority', 'high')->count(),
                'medium' => Task::where('priority', 'medium')->count(),
                'low' => Task::where('priority', 'low')->count(),
            ]
        ];
        
        return response()->json($stats);
    }
}