<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // GET /api/tasks
    public function index(Request $request)
    {
        $tasks = Task::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'tasks' => $tasks,
        ]);
    }

    // POST /api/tasks
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $task = $request->user()->tasks()->create([
            'title' => $data['title'],
            'completed' => false,
        ]);

        return response()->json(['task' => $task], 201);
    }

    // PUT /api/tasks/{task}
    public function update(Request $request, Task $task)
    {
        // Seguridad: que solo puedas editar tus tareas
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'completed' => ['sometimes', 'boolean'],
        ]);

        $task->update($data);

        return response()->json([
            'task' => $task->fresh(),
        ]);
    }

    // DELETE /api/tasks/{task}
    public function destroy(Request $request, Task $task)
    {
        // Seguridad: que solo puedas borrar tus tareas
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $task->delete();

        return response()->json(['ok' => true]);
    }
}
