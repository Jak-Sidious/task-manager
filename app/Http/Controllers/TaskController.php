<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::with('tasks')->get();
        return view('tasks.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $projects = Project::all();
        return view('tasks.create', compact('projects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'priority' => 'required|in:high,medium,low',
            'project_id' => 'required|exists:projects,id'
        ]);

        // Get the highest sort_order for this project
        $maxOrder = Task::where('project_id', $request->project_id)->max('sort_order') ?? 0;

        Task::create([
            'name' => $request->name,
            'priority' => $request->priority,
            'project_id' => $request->project_id,
            'sort_order' => $maxOrder + 1
        ]);

        // Handle both AJAX and regular requests
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Task created successfully']);
        }

        return redirect()->route('tasks.index')->with('success', 'Task created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        $task->load('project');
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $projects = Project::all();
        return view('tasks.edit', compact('task', 'projects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'priority' => 'required|in:high,medium,low',
            'project_id' => 'sometimes|exists:projects,id'
        ]);

        $task->update($request->only(['name', 'priority', 'project_id']));

        // Handle both AJAX and regular requests
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Task updated successfully']);
        }

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Task deleted successfully']);
        }

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');
    }

    public function reorder(Request $request)
    {
        $tasks = $request->input('tasks');

        foreach ($tasks as $index => $taskId) {
            Task::where('id', $taskId)->update([
                'sort_order' => $index + 1
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Tasks reordered successfully']);
    }
}
