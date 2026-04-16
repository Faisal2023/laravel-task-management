<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');

        $tasks = Task::when($status, fn ($query, $value) => $query->where('status', $value))
<<<<<<< HEAD
            ->orderByRaw("CASE WHEN priority = 'high' THEN 1 WHEN priority = 'medium' THEN 2 WHEN priority = 'low' THEN 3 END")
=======
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
            ->orderByDesc('created_at')
            ->get();

        return view('tasks.index', compact('tasks', 'status'));
    }

<<<<<<< HEAD
    public function table(Request $request)
    {
        $status = $request->query('status');
        $sort = $request->query('sort', 'priority');
        $direction = $request->query('direction', 'asc');

        $tasks = Task::when($status, fn ($query, $value) => $query->where('status', $value));

        if ($sort === 'priority') {
            $tasks = $tasks->orderByRaw("CASE WHEN priority = 'high' THEN 1 WHEN priority = 'medium' THEN 2 WHEN priority = 'low' THEN 3 END {$direction}");
        } elseif ($sort === 'status') {
            $tasks = $tasks->orderByRaw("CASE WHEN status = 'pending' THEN 1 WHEN status = 'completed' THEN 2 END {$direction}");
        } elseif ($sort === 'title') {
            $tasks = $tasks->orderBy('title', $direction);
        } else {
            $tasks = $tasks->orderBy('created_at', $direction);
        }

        $tasks = $tasks->orderByDesc('created_at')->get();

        return view('tasks.table', compact('tasks', 'status', 'sort', 'direction'));
    }

=======
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
<<<<<<< HEAD
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
=======
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
        ]);

        Task::create($validated + ['status' => 'pending']);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,completed',
<<<<<<< HEAD
            'priority' => 'sometimes|in:low,medium,high',
            'due_date' => 'nullable|date',
=======
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        abort(404);
    }
}
