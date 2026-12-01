<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function index()
    {
        return Inertia::render('tasks/Index', [
            'tasks' => fn () => Task::latest()->get(),

            'statistics' => fn () => [
                'total' => Task::count(),

                'completed' => Task::where(
                    'status',
                    'completed'
                )->count(),

                'in_progress' => Task::where(
                    'status',
                    'in_progress'
                )->count(),

                'pending' => Task::whereIn(
                    'status',
                    ['todo', 'on_hold']
                )->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',

            'status' => 'required|in:todo,in_progress,on_hold,completed',
            'priority' => 'required|in:low,medium,high',

            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        Task::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'completed_at' => $validated['status'] === 'completed'
                ? now()
                : null,
        ]);

        return redirect()->route('tasks.index');
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',

            'status' => 'required|in:todo,in_progress,on_hold,completed',
            'priority' => 'required|in:low,medium,high',

            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $completedAt = null;

        if ($validated['status'] === 'completed') {
            $completedAt = $task->completed_at ?? now();
        }

        $task->update([
            ...$validated,
            'completed_at' => $completedAt,
        ]);

        return redirect()->route('tasks.index');
    }

    public function toggle(Task $task)
    {
        $user = request()->user();
    
        // Check whether this task belongs to the logged-in user.
        abort_unless(
            $user->tasks()->whereKey($task->id)->exists(),
            404
        );
    
        $isCompleting = $task->status !== 'completed';
    
        $task->update([
            'status' => $isCompleting ? 'completed' : 'todo',
            'completed_at' => $isCompleting ? now() : null,
        ]);
    
        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index');
    }
}
