<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskLog extends Model
{
    protected $fillable = ['task_id', 'action', 'message', 'details'];

    protected $casts = [
        'details' => 'array'
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
