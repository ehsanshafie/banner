<x-layout.app>
    <h1 class="text-2xl font-bold mb-6">تودوهای من</h1>

    <div class="grid lg:grid-cols-[20rem_1fr] gap-6">
        {-- Create form --}
        <div class="card bg-base-100 shadow-sm lg:sticky lg:top-4 self-start">
            <div class="card-body p-5">
                <h2 class="font-semibold">افزودن Todo</h2>
                <form wire:submit="create" class="mt-3 space-y-3">
                    <div>
                        <label class="label" for="todo-title"><span class="label-text">عنوان</span></label>
                        <input id="todo-title" type="text" wire:model="newTitle" maxlength="200"
                            class="input input-bordered w-full" aria-required="true" />
                        @error('newTitle') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label" for="todo-due"><span class="label-text">موعد</span></label>
                        <input id="todo-due" type="date" wire:model="newDueAt" class="input input-bordered w-full" />
                    </div>
                    <div>
                        <label class="label" for="todo-link"><span class="label-text">وصل‌شدن به وظیفه</span></label>
                        <select id="todo-link" wire:model="newTodoableId" class="select select-bordered w-full">
                            <option value="">— مستقل —</option>
                            @foreach ($this->attachableTasks() as $task)
                                <option value="{{ $task->id }}">{{ $task->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-full" wire:loading.attr="disabled">افزودن</button>
                </form>
            </div>
        </div>

        {-- List --}
        <div>
            <div class="input input-bordered input-sm w-full max-w-md mb-4">
                <span class="w-10 flex justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </span>
                <input type="search" wire:model.debounce.300ms="search" placeholder="جستجو..." aria-label="جستجو در تودوها" />
            </div>

            <ul class="space-y-2">
                @foreach ($todos as $todo)
                    <li class="card bg-base-100 shadow-sm card-bordered">
                        <div class="card-body p-4 flex items-center gap-3">
                            <input
                                type="checkbox"
                                class="checkbox checkbox-primary checkbox-sm"
                                {{ $todo->is_done ? 'checked' : '' }}
                                wire:loading.attr="disabled"
                                @change="$wire.toggle('{{ $todo->getKey() }}')"
                                aria-label="تغییر وضعیت Todo"
                            />
                            <div class="flex-1 min-w-0">
                                <p class="{{ $todo->is_done ? 'line-through text-base-content/40' : 'font-medium' }} break-all">
                                    {{ $todo->title }}
                                </p>
                                @if ($todo->todoable)
                                    <span class="text-xs text-base-content/40">
                                        وصل‌شده به: {{ $todo->todoable->title ?? '—' }}
                                    </span>
                                @endif
                                @if ($todo->due_at)
                                    <span class="text-xs {{ $todo->isOverdue() ? 'text-error' : 'text-base-content/40' }}">
                                        {{ $todo->due_at->translatedFormat('Y/m/d H:i') }}
                                        @if ($todo->isOverdue()) — تأخیر @endif
                                    </span>
                                @endif
                            </div>
                            <button type="button" class="btn btn-ghost btn-xs btn-circle"
                                wire:loading.attr="disabled"
                                wire:click="delete('{{ $todo->getKey() }}')"
                                aria-label="حذف Todo">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" /></svg>
                            </button>
                        </div>
                    </li>
                @empty
                    <li class="text-center text-base-content/40 py-16">هنوز Todoیی وجود ندارد.</li>
                @endforeach
            </ul>
        </div>
    </div>
</x-layout.app>
