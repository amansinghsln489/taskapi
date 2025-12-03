<?php

// app/Http/Controllers/TaskController.php
namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    // GET /api/tasks?page=1&limit=10&search=abc&sort_by=title&order=asc&category_id=1
    public function index(Request $request)
    {
        $query = Task::with('category')
            ->where('user_id', $request->user()->id);

        // Search
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }

        // Sorting
        $sortBy = $request->query('sort_by', 'created_at');
        $order  = $request->query('order', 'desc');

        if (! in_array($sortBy, ['title', 'status', 'due_date', 'created_at'])) {
            $sortBy = 'created_at';
        }
        if (! in_array(strtolower($order), ['asc', 'desc'])) {
            $order = 'desc';
        }

        $query->orderBy($sortBy, $order);

        // Pagination
        $limit = (int) $request->query('limit', 10);
        $tasks = $query->paginate($limit)->appends($request->query());

        return response()->json($tasks);
    }

    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        // Handle file upload
        if ($request->hasFile('file')) {
            $file     = $request->file('file');
            $path     = $file->store('tasks', 'public');

            $data['file_path']          = $path;
            $data['file_original_name'] = $file->getClientOriginalName();
            $data['file_mime_type']     = $file->getClientMimeType();
        }

        $task = Task::create($data)->load('category');

        return response()->json([
            'message' => 'Task created successfully',
            'data'    => $task,
        ], 201);
    }

    public function show(Task $task)
    {
        $this->authorizeTask($task);

        return response()->json([
            'data' => $task->load('category'),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorizeTask($task);

        $data = $request->validated();

        // Handle file upload (replace old file if exists)
        if ($request->hasFile('file')) {
            if ($task->file_path) {
                Storage::disk('public')->delete($task->file_path);
            }

            $file = $request->file('file');
            $path = $file->store('tasks', 'public');

            $data['file_path']          = $path;
            $data['file_original_name'] = $file->getClientOriginalName();
            $data['file_mime_type']     = $file->getClientMimeType();
        }

        $task->update($data);

        return response()->json([
            'message' => 'Task updated successfully',
            'data'    => $task->load('category'),
        ]);
    }

    public function destroy(Task $task)
    {
        $this->authorizeTask($task);

        if ($task->file_path) {
            Storage::disk('public')->delete($task->file_path);
        }

        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully',
        ]);
    }

    protected function authorizeTask(Task $task): void
    {
        if ($task->user_id !== auth()->id()) {
            abort(403, 'You are not allowed to access this task');
        }
    }
}

