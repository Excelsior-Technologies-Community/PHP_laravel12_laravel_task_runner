<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class CreateTask extends Command
{
    protected $signature = 'task:create {title} {--description=} {--priority=medium} {--due-date=}';
    protected $description = 'Create a new task';

    public function handle()
    {
        $task = Task::create([
            'title' => $this->argument('title'),
            'description' => $this->option('description'),
            'priority' => $this->option('priority'),
            'due_date' => $this->option('due-date') ?: null,
            'metadata' => ['created_by' => 'command_line']
        ]);
        
        $this->info("Task created successfully! ID: {$task->id}");
        
        return Command::SUCCESS;
    }
}