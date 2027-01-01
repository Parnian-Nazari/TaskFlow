<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Task::where(function ($query) use ($request) {
            $query->where('user_id', $request->user()->id)
                  ->orWhere('assigned_to', $request->user()->id);
        });

        if ($request->filled('status')) {
            $request->validate([
                'status' => 'in:pending,done',
            ]);

            $query->where('status', $request->status);
        }

        if ($request->filled('assigned_to')) {
            $request->validate([
                'assigned_to' => 'integer|exists:users,id',
            ]);

            $query->where('assigned_to', $request->assigned_to);
        }

        $tasks = $query->with(['user', 'assignee'])
                       ->latest()
                       ->get();

        return response()->json([
            'tasks' => $tasks,
        ]);
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        if (!empty($validated['assigned_to']) && (int) $validated['assigned_to'] === (int) $request->user()->id) {
            return response()->json(['message' => 'A task cannot be assigned to its creator.'], 422);
        }

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'user_id' => $request->user()->id,
            'assigned_to' => $validated['assigned_to'] ?? null,
        ]);

        return response()->json([
            'message' => 'Task created successfully',
            'task' => $task,
        ], 201);
    }

    
    public function show(Request $request, Task $task)
    {
        abort_unless(
            $task->user_id === $request->user()->id ||
            $task->assigned_to === $request->user()->id,
            403
        );

        return response()->json([
            'task' => $task->load(['user', 'assignee']),
        ]);
    }

    
    public function update(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'assigned_to' => 'sometimes|nullable|exists:users,id',
        ]);

        if (array_key_exists('assigned_to', $validated) && !empty($validated['assigned_to']) && (int) $validated['assigned_to'] === (int) $request->user()->id) {
            return response()->json(['message' => 'A task cannot be assigned to its creator.'], 422);
        }

        $task->update($validated);

        return response()->json([
            'message' => 'Task updated successfully',
            'task' => $task,
        ]);
    }

    
    public function destroy(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully',
        ]);
    }

    
    public function updateStatus(Request $request, Task $task)
    {
        abort_unless(
            $task->user_id === $request->user()->id ||
            $task->assigned_to === $request->user()->id,
            403
        );

        $validated = $request->validate([
            'status' => 'required|in:pending,done',
        ]);

        $task->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Task status updated successfully',
            'task' => $task,
        ]);
    }
}
