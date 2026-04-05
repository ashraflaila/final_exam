<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display active tasks with Category Name and Task Owner.
     */
    public function index()
    {
        $tasks = Task::with(['category', 'user'])->latest()->get();
        return view('task.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create()
    {
        $categories = Category::all();
        $users = User::all();
        return view('task.create', compact('categories', 'users'));
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,completed',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
        ]);

        Task::create($request->all());

        return response()->json([
            'icon' => 'success',
            'title' => 'Task created successfully!',
        ]);
    }

    /**
     * Show the form for editing a task.
     */
    public function edit(Task $task)
    {
        $categories = Category::all();
        $users = User::all();
        return view('task.edit', compact('task', 'categories', 'users'));
    }

    /**
     * Update an existing task.
     */
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,completed',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $task->update($request->all());

        return response()->json([
            'icon' => 'success',
            'title' => 'Task updated successfully!',
            'redirect' => route('tasks.index'),
        ]);
    }

    /**
     * Soft delete a task (move to archive).
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            'icon' => 'success',
            'title' => 'Task moved to archive!',
        ]);
    }

    /**
     * Display trashed (archived) tasks.
     */
    public function trashed()
    {
        $tasks = Task::onlyTrashed()->with(['category', 'user'])->latest('deleted_at')->get();
        return view('task.trashed', compact('tasks'));
    }

    /**
     * Restore a soft-deleted task.
     */
    public function restore($id)
    {
        $task = Task::onlyTrashed()->findOrFail($id);
        $task->restore();

        return response()->json([
            'icon' => 'success',
            'title' => 'Task restored successfully!',
        ]);
    }

    /**
     * Permanently delete a task.
     */
    public function forceDelete($id)
    {
        $task = Task::onlyTrashed()->findOrFail($id);
        $task->forceDelete();

        return response()->json([
            'icon' => 'success',
            'title' => 'Task permanently deleted!',
        ]);
    }
}
