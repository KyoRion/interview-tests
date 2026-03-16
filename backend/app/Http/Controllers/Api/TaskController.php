<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     *
     * GET /api/tasks
     *
     * Supports query params:
     *   - status: filter by status (todo, in_progress, done)
     *   - assigned_to: filter by assignee user id
     *   - search: search by title (partial match)
     *   - per_page: items per page (default 15)
     *   - page: page number
     */
    public function index(Request $request): JsonResponse
    {
        $query = Task::with('assignee');

        // Role-based filtering: regular users can only see their own tasks
        if (! $request->user()->isAdmin()) {
            $query->where('assigned_to', $request->user()->id);
        }

        // Optional filters
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->input('assigned_to'));
        }

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->input('search') . '%');
        }

        // Order by latest first
        $query->orderBy('created_at', 'desc');

        // Paginate
        $perPage = $request->input('per_page', 15);
        $tasks = $query->paginate($perPage);

        return TaskResource::collection($tasks)->response();
    }

    /**
     * Store a newly created task.
     *
     * POST /api/tasks
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $validated = $request->validated();

        // Regular users can only create tasks assigned to themselves
        if (! $request->user()->isAdmin()) {
            $validated['assigned_to'] = $request->user()->id;
        }

        $task = Task::create($validated);
        $task->load('assignee');

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified task.
     *
     * GET /api/tasks/{task}
     */
    public function show(Task $task): JsonResponse
    {
        Gate::authorize('view', $task);

        $task->load('assignee');

        return response()->json([
            'task' => new TaskResource($task),
        ]);
    }

    /**
     * Update the specified task.
     *
     * PUT /api/tasks/{task}
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        Gate::authorize('update', $task);

        $validated = $request->validated();

        // Regular users cannot reassign tasks to others
        if (! $request->user()->isAdmin() && isset($validated['assigned_to'])) {
            $validated['assigned_to'] = $request->user()->id;
        }

        $task->update($validated);
        $task->load('assignee');

        return response()->json([
            'message' => 'Task updated successfully.',
            'task' => new TaskResource($task),
        ]);
    }

    /**
     * Remove the specified task (hard delete).
     *
     * DELETE /api/tasks/{task}
     */
    public function destroy(Task $task): JsonResponse
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully.',
        ]);
    }
}
