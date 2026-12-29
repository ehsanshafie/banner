<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request): \Illuminate\View\View
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $todos = Todo::query()
            ->forUser($user)
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('todos.index', compact('todos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'due_at' => ['nullable', 'date'],
            'todoable_type' => ['nullable', 'string', 'max:150'],
            'todoable_id' => ['nullable', 'integer'],
        ]);

        $data['user_id'] = $request->user()->getKey();

        Todo::create($data);

        return redirect()->back()->with('success', 'Todo اضافه شد.');
    }

    public function update(Request $request, Todo $todo): RedirectResponse
    {
        $this->authorize('update', $todo);

        $todo->update($request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:200'],
            'is_done' => ['sometimes', 'boolean'],
            'due_at' => ['sometimes', 'nullable', 'date'],
        ]));

        return redirect()->back();
    }

    public function destroy(Request $request, Todo $todo): RedirectResponse
    {
        $this->authorize('delete', $todo);

        $todo->delete();

        return redirect()->back()->with('success', 'Todo حذف شد.');
    }
}
