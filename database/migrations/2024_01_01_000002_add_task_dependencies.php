<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('task_dependencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->onDelete('cascade');
            $table->foreignId('depends_on_task_id')->constrained('tasks')->onDelete('cascade');
            $table->timestamps();
        });
        
        Schema::table('tasks', function (Blueprint $table) {
            $table->integer('estimated_duration')->nullable(); // in minutes
            $table->integer('actual_duration')->nullable(); // in minutes
            $table->foreignId('parent_task_id')->nullable()->constrained('tasks')->onDelete('cascade');
            $table->integer('progress_percentage')->default(0);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('task_dependencies');
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['estimated_duration', 'actual_duration', 'parent_task_id', 'progress_percentage']);
        });
    }
};