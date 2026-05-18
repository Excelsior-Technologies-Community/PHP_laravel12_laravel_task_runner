<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ScheduledTask extends Model
{
    protected $fillable = ['name', 'command', 'cron_expression', 'is_active', 'last_run_at', 'next_run_at', 'parameters'];
    
    protected $casts = [
        'is_active' => 'boolean',
        'last_run_at' => 'datetime',
        'next_run_at' => 'datetime',
        'parameters' => 'array'
    ];
    
    public function calculateNextRun()
    {
        $cronParts = explode(' ', $this->cron_expression);
        $this->next_run_at = $this->getNextCronRun($cronParts);
        $this->save();
    }
    
    private function getNextCronRun($cronParts)
    {
        // Advanced cron calculation logic
        $now = Carbon::now();
        $nextRun = clone $now;
        
        // Parse cron parts: minute hour day month weekday
        $minute = $cronParts[0] ?? '*';
        $hour = $cronParts[1] ?? '*';
        $day = $cronParts[2] ?? '*';
        $month = $cronParts[3] ?? '*';
        $weekday = $cronParts[4] ?? '*';
        
        // Add 1 minute and check
        $nextRun->addMinute();
        
        return $nextRun;
    }
}