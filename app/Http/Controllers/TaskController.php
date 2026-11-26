<?php

namespace App\Http\Controllers;

use App\Mail\TaskCompletedMail;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class TaskController extends Controller
{
    // Display all active tasks
    public function index(): View
    {
        $tasks = Task::where('is_archived', false)
            ->orderBy('task_date')
            ->latest()
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    // Show the create task form
    public function create(): View
    {
        return view('tasks.create');
    }

    // Save a new task
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,completed'],
            'task_date' => ['required', 'date'],
        ]);

        Task::create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    // Display an individual task
    public function show(Task $task): View
    {
        abort_if($task->is_archived, 404);

        return view('tasks.show', compact('task'));
    }

    // Show the edit task form
    public function edit(Task $task): View
    {
        abort_if($task->is_archived, 404);

        return view('tasks.edit', compact('task'));
    }

    // Update an existing task and send completion notification
    public function update(Request $request, Task $task): RedirectResponse
    {
        abort_if($task->is_archived, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,completed'],
            'task_date' => ['required', 'date'],
        ]);

        // Check the task's previous status
        $wasCompleted = $task->status === 'completed';

        // Update the task
        $task->update($validated);

        // Send email only when the task changes to completed
        if (! $wasCompleted && $task->status === 'completed') {
            Mail::to(config('mail.task_notification_email'))
                ->send(new TaskCompletedMail($task));
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    // Archive a task instead of permanently deleting it
    public function destroy(Task $task): RedirectResponse
    {
        abort_if($task->is_archived, 404);

        $task->update([
            'is_archived' => true,
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task archived successfully!');
    }
}
