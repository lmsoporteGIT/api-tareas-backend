<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * �0�3�6�9�9�1 Obtener las tareas del usuario autenticado
     */
    public function myTasks(Request $request)
    {
        $user = $request->user(); // Usuario autenticado

        // Aseg��rate de que el modelo User tenga la relaci��n tasks() definida
        return response()->json($user->tasks);
    }

    /**
     * �9�7 Mostrar todas las tareas de un usuario espec��fico
     */
    public function index(User $user)
    {
        return response()->json($user->tasks);
    }

    /**
     * �7�7 Crear una nueva tarea para un usuario espec��fico
     */
    public function store(Request $request, User $user)
    {
        $validated = $request->validate([
            'task' => 'required|string|max:150',
            'completed' => 'boolean',
            'date' => 'nullable|date', // �9�1�1�5 Validaci��n del campo fecha
        ]);

        $task = $user->tasks()->create([
            'task' => $validated['task'],
            'completed' => $validated['completed'] ?? false,
            'date' => $validated['date'] ?? null,
        ]);

        return response()->json($task, 201);
    }

    /**
     * Tachar una tarea existente
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'task' => 'required|string|max:150',
            'completed' => 'required|boolean',
            'date' => 'nullable|date',
        ]);

        $task->update($validated);

        return response()->json($task, 200);
    }

    /**
 * 🔧 Modificar solo el estado 'completed' de una tarea propia
 */

    /* Modificar una tarea   */
    public function modificar(Request $request, Task $task)
    {
        $validated = $request->validate([
            'task' => 'required|string|max:150',
            'completed' => 'required|boolean',
            'date' => 'nullable|date',
        ]);
        $task->update($validated);

        return response()->json($task, 200);
    }

    /**
     * �7�4 Eliminar una tarea
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json(null, 204);
    }

    /**
     * �9�1 Mostrar todas las tareas (ruta p��blica)
     */
    public function listAll()
    {
        $tasks = Task::all();

        return response()->json($tasks);
    }

    public function storeMyTask(Request $request)
    {
        $validated = $request->validate([
            'task' => 'required|string|max:150',
            'completed' => 'boolean',
            'date' => 'nullable|date',
        ]);

        $task = $request->user()->tasks()->create([
            'task' => $validated['task'],
            'completed' => $validated['completed'] ?? false,
            'date' => $validated['date'] ?? null,
        ]);

        return response()->json($task, 201);
    }
}