<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Resources\TaskResource;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::latest()->paginate(1);

        return TaskResource::collection($tasks)
            ->additional([
                'meta' => [
                    'current_page' => $tasks->currentPage(),
                    'per_page' => $tasks->perPage(),
                    'last_page' => $tasks->lastPage()
                ]
            ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('tasks', 'public');

        $task = Task::create($data);

        return new TaskResource($task);
    }

    public function show(Task $task)
    {
        return new TaskResource($task);
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($task->image) Storage::disk('public')->delete($task->image);

            $data['image'] = $request->file('image')->store('tasks', 'public');
        }

        $task->update($data);

        return new TaskResource($task);
    }

    public function destroy(Task $task)
    {
        if ($task->image) Storage::disk('public')->delete($task->image);

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}