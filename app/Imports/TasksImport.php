<?php

namespace App\Imports;

use App\Models\Task;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TasksImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Task([
            'title' => $row['title'],
            'description' => $row['description'] ?? null,
            'priority' => $row['priority'] ?? 'medium',
            'due_date' => $row['due_date'] ?? null,
            'assigned_to' => $row['assigned_to'] ?? null
        ]);
    }
}