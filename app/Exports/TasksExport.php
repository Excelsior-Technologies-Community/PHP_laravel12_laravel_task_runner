<?php

namespace App\Exports;

use App\Models\Task;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TasksExport implements FromCollection, WithHeadings, WithMapping
{
    protected $status;
    
    public function __construct($status = null)
    {
        $this->status = $status;
    }
    
    public function collection()
    {
        $query = Task::query();
        
        if ($this->status) {
            $query->where('status', $this->status);
        }
        
        return $query->get();
    }
    
    public function headings(): array
    {
        return [
            'ID', 'Title', 'Description', 'Priority', 'Status', 
            'Due Date', 'Completed At', 'Created At'
        ];
    }
    
    public function map($task): array
    {
        return [
            $task->id,
            $task->title,
            $task->description,
            $task->priority,
            $task->status,
            $task->due_date,
            $task->completed_at,
            $task->created_at
        ];
    }
}