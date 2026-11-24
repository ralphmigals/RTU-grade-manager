<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Assessment;
use App\Models\Course;
use App\Models\Task;
use App\TaskStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks with optional filters.
     */
    public function index(Request $request): Response
    {
        $userId = $request->user()->id;

        $tasks = Task::where('user_id', $userId)
            ->with(['course', 'assessment'])
            ->when($request->input('course'), fn ($query, string $courseId): mixed => $query->where('course_id', $courseId))
            ->when($request->input('status'), fn ($query, string $status): mixed => $query->where('status', $status))
            ->when($request->input('search'), fn ($query, string $search): mixed => $query->where('title', 'like', '%'.$search.'%'))
            ->orderByRaw('CASE WHEN status = ? THEN 1 ELSE 0 END', [TaskStatus::Done->value])
            ->orderBy('due_at')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Tasks/Index', [
            'tasks' => $tasks,
            'courses' => Course::where('user_id', $userId)->orderBy('code')->get(['id', 'code', 'name']),
            'filters' => $request->only(['course', 'status', 'search']),
        ]);
    }

    /**
     * Show the form for creating a new task.
     */
    public function create(): Response
    {
        $userId = auth()->id();

        return Inertia::render('Tasks/Create', [
            'courses' => Course::where('user_id', $userId)->orderBy('code')->get(['id', 'code', 'name']),
            'assessments' => Assessment::where('user_id', $userId)->orderBy('title')->get(['id', 'title', 'course_id']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        Task::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Uzdevums ir pievienots.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task): Response
    {
        $this->authorize('view', $task);

        return Inertia::render('Tasks/Show', [
            'task' => $task->load(['course', 'assessment']),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task): Response
    {
        $this->authorize('update', $task);
        $userId = auth()->id();

        return Inertia::render('Tasks/Edit', [
            'task' => $task,
            'courses' => Course::where('user_id', $userId)->orderBy('code')->get(['id', 'code', 'name']),
            'assessments' => Assessment::where('user_id', $userId)->orderBy('title')->get(['id', 'title', 'course_id']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $task->update($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Uzdevums ir atjaunināts.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Uzdevums ir dzēsts.');
    }
}
