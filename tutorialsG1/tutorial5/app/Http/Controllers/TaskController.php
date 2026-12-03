<?php


namespace App\Http\Controllers;


use App\Models\Task;
use Illuminate\Http\Request;


class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::latest();


        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }


        $tasks = $query->get();


        if ($request->ajax()) {
            return response()->json($tasks);
        }


        return view('tasks.index', compact('tasks'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
        ]);


        Task::create($validated);


        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }


    public function delete(Task $task)
    {
        return view(
            'tasks.partials.delete-confirmation',
            compact('task')
        );
    }


public function destroy(Task $task)
{
    $task->delete();


    return response()->json([
        'message' => 'Task deleted successfully!'
    ]);
}


}