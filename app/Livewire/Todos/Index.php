<?php

declare(strict_types=1);

namespace App\Livewire\Todos;

use App\Models\Task;
use App\Models\Todo;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Personal todo list — standalone todos plus polymorphically attached ones
 * (to a task or project).
 */
class Index extends Component
{
    public string $search = '';

    public string $newTitle = '';

    public ?string $newDueAt = null;

    public ?string $newTodoableId = null;

    #[Computed]
    public function todos(): Collection
    {
        return Todo::query()
            ->forUser(auth()->user())
            ->when($this->search !== '', fn ($q) => $q->where('title', 'like', '%'.$this->search.'%'))
            ->orderByDesc('created_at')
            ->get();
    }

    #[Computed]
    public function attachableTasks(): Collection
    {
        return Task::query()
            ->whereIn('project_id', auth()->user()->projects()->pluck('id')->all())
            ->orderBy('title')
            ->get(['id', 'title']);
    }

    public function create(): void
    {
        $this->validate([
            'newTitle' => ['required', 'string', 'max:200'],
            'newDueAt' => ['nullable', 'date'],
        ]);

        Todo::create([
            'user_id' => auth()->user()->getKey(),
            'title' => $this->newTitle,
            'due_at' => $this->newDueAt,
            'todoable_type' => $this->newTodoableId !== null ? Task::class : null,
            'todoable_id' => $this->newTodoableId !== null ? (int) $this->newTodoableId : null,
        ]);

        $this->newTitle = '';
        $this->newDueAt = null;
        $this->newTodoableId = null;
    }

    public function toggle(string $todoId): void
    {
        $todo = Todo::findOrFail($todoId);
        $this->authorize('update', $todo);

        $todo->update(['is_done' => ! $todo->is_done]);
    }

    public function delete(string $todoId): void
    {
        $todo = Todo::findOrFail($todoId);
        $this->authorize('delete', $todo);

        $todo->delete();
    }

    public function render()
    {
        return view('livewire.todos.index');
    }
}
