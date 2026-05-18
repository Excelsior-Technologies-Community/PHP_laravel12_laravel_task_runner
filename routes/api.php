<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
// routes/api.php - Add these routes
Route::prefix('v1')->group(function () {
    // Existing routes...
    
    // Bulk operations
    Route::post('tasks/bulk', [TaskApiController::class, 'bulkStore']);
    Route::post('tasks/bulk/process', [TaskApiController::class, 'bulkProcess']);
    
    // Analytics and reports
    Route::get('analytics', [TaskApiController::class, 'getAnalytics']);
    Route::get('statistics', [TaskApiController::class, 'getStatistics']);
    
    // Export functionality
    Route::get('tasks/export/{format?}', [TaskApiController::class, 'export']);
    
    // Task dependencies
    Route::post('tasks/{task}/dependencies', [TaskApiController::class, 'addDependency']);
    Route::get('tasks/{task}/dependencies', [TaskApiController::class, 'getDependencies']);
    
    // Task recurrence
    Route::post('tasks/{task}/recurrence', [TaskApiController::class, 'setRecurrence']);
    Route::delete('tasks/{task}/recurrence', [TaskApiController::class, 'removeRecurrence']);
});