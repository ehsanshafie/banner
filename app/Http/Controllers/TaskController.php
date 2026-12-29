<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(StoreTaskRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('update', Task::class);

        $data = $request->validated();
        $data['position'] = Task::query()->where('project_id', $data['project_id'])->max('position') + 1;

        $task = Task::create($data);
        $this->dispatchEmbeddingJob($task);

        if ($request->expectsJson()) {
            return response()->json([new TaskResource($task)], 201);
        }

        return redirect()->back()->with('success', 'وظیفه ایجاد شد.');
    }

    public function update(UpdateTaskRequest $request, Task $task): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $task);

        $task->update($request->validated());
        $this->dispatchEmbeddingJob($task);

        if ($request->expectsJson()) {
            return response()->json([new TaskResource($task)]);
        }

        return redirect()->back()->with('success', 'وظیفه به‌روز شد.');
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()->back()->with('success', 'وظیفه حذف شد.');
    }

    private function dispatchEmbeddingJob(Task $task): void
    {
        \App\Jobs\ReindexTaskEmbeddingJob::dispatch($task->getKey());
    }
}
