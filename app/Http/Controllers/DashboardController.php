<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tasks' => Task::count(),
            'pending_tasks' => Task::where('status', 'pending')->count(),
            'completed_tasks' => Task::where('status', 'completed')->count(),
            'failed_tasks' => Task::where('status', 'failed')->count(),
            'recent_tasks' => Task::latest()->take(10)->get(),
            'priority_breakdown' => [
                'urgent' => Task::where('priority', 'urgent')->count(),
                'high' => Task::where('priority', 'high')->count(),
                'medium' => Task::where('priority', 'medium')->count(),
                'low' => Task::where('priority', 'low')->count(),
            ]
        ];
        
        return view('dashboard', $stats);
    }
}