<div
    wire:island
    wire:key="task-detail-root"
    x-data="{ open: true }"
    x-cloak
    class="fixed inset-0 z-50"
>
    {-- Backdrop --}
    <div
        class="absolute inset-0 bg-black/40"
        x-on:click="open = false"
        aria-label="بستن دریچهٔ وظیفه"
        role="button"
        tabindex="-1"
    ></div>

    <aside
        x-show="open"
        x-transition.duration.300ms
        class="absolute inset-y-0 inset-x-0 sm:inset-x-auto sm:right-0 w-full sm:max-w-xl bg-base-100 shadow-2xl flex flex-col"
        aria-label="جزئیات وظیفه"
    >
        {-- Header --}
        <div class="flex items-center justify-between px-5 py-4 border-b border-base-300">
            <div class="min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="{{ $task->priority->badgeClass() }}">{{ $task->priority->label() }}</span>
                    <span class="text-xs text-base-content/50">{{ $task->status->label() }}</span>
                    @if ($task->isOverdue())
                        <span class="badge badge-error badge-sm">تأخیر</span>
                    @endif
                </div>
                <h2 class="font-bold text-lg mt-1 break-all">{{ $task->title }}</h2>
            </div>
            <button type="button" class="btn btn-sm btn-ghost btn-circle" x-on:click="open = false" aria-label="بستن">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        {-- Body --}
        <div class="flex-1 overflow-y-auto px-5 py-4 space-y-6">
            {-- Editable fields --}
            <form wire:submit="updateTask" class="space-y-4">
                <div>
                    <label class="label" for="title"><span class="label-text">عنوان</span></label>
                    <input id="title" type="text" wire:model="title" maxlength="200"
                        class="input input-bordered w-full" aria-required="true" />
                    @error('title') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label" for="description"><span class="label-text">توضیحات</span></label>
                    <textarea id="description" wire:model="description" rows="4"
                        class="textarea textarea-bordered w-full"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="label" for="priority"><span class="label-text">اولویت</span></label>
                        <select id="priority" wire:model="priority" class="select select-bordered w-full">
                            @foreach (\App\Enums\TaskPriority::cases() as $p)
                                <option value="{{ $p->value }}">{{ $p->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label" for="due"><span class="label-text">موعد مقرر</span></label>
                        <input id="due" type="date" wire:model="dueDate" class="input input-bordered w-full" />
                    </div>
                    <div>
                        <label class="label" for="assignee"><span class="label-text">مسئول</span></label>
                        <select id="assignee" wire:model="assigneeId" class="select select-bordered w-full">
                            <option value="">—</option>
                            @foreach ($this->assignees() as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label" for="hours"><span class="label-text">ساعت پیش‌بینی‌شده</span></label>
                        <input id="hours" type="number" step="0.5" min="0" wire:model="estimatedHours"
                            class="input input-bordered w-full" />
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary btn-sm" wire:loading.attr="disabled">ذخیره</button>
                </div>
            </form>

            {-- Time logging --}
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-sm">زمان صرف‌شده</h3>
                        <span class="text-sm">
                            {{ $task->actual_hours }}h / {{ $task->estimated_hours ?? '—' }}h
                        </span>
                    </div>

                    @if ($showTimeForm)
                        <div class="flex gap-2 mt-2">
                            <input type="number" step="0.5" min="0" wire:model="timeEntry"
                                placeholder="ساعت" class="input input-bordered input-sm flex-1" aria-label="ساعت‌ها" />
                            <button type="button" class="btn btn-outline btn-sm" wire:loading.attr="disabled" wire:click="logTime">ثبت</button>
                            <button type="button" class="btn btn-ghost btn-sm" wire:click="showTimeForm = false">انصراف</button>
                        </div>
                        @error('timeEntry') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    @else
                        <button type="button" class="btn btn-ghost btn-sm mt-2" wire:click="showTimeForm = true">+ ثبت زمان</button>
                    @endif
                </div>
            </div>

            {-- Subtasks checklist --}
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="font-semibold text-sm">چک‌لیست ({{ $this->subtasks()->count() }})</h3>

                    @if ($this->subtasks()->isNotEmpty())
                        @foreach ($this->subtasks() as $subtask)
                            <div class="flex items-center gap-2 mt-2">
                                <input
                                    type="checkbox"
                                    class="checkbox checkbox-sm checkbox-primary"
                                    aria-label="تغییر وضعیت وظیفه فرعی"
                                    {{ $subtask->is_done ? 'checked' : '' }}
                                    @change="$wire.toggleSubtask('{{ $subtask->getKey() }}')"
                                />
                                <span class="text-sm {{ $subtask->is_done ? 'line-through text-base-content/40' : '' }}">
                                    {{ $subtask->title }}
                                </span>
                                <button type="button" class="btn btn-ghost btn-xs btn-circle no-drag"
                                    wire:click="deleteSubtask('{{ $subtask->getKey() }}')"
                                    aria-label="حذف">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" /></svg>
                                </button>
                            </div>
                        @endforeach
                    @else
                        <p class="text-sm text-base-content/40 mt-2">هنوز چک‌لیست ندارید.</p>
                    @endforeach

                    <div class="flex gap-2 mt-3">
                        <input
                            type="text"
                            wire:model="newSubtaskTitle"
                            placeholder="وظیفه فرعی جدید..."
                            class="input input-bordered input-sm flex-1"
                            aria-label="وظیفه فرعی جدید"
                            @keydown.enter.prevent="$wire.addSubtask()"
                        />
                        <button type="button" class="btn btn-outline btn-sm" wire:loading.attr="disabled" wire:click="addSubtask">افزودن</button>
                    </div>
                </div>
            </div>

            {-- Comments --}
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="font-semibold text-sm">نظرات ({{ $this->comments()->count() }})</h3>

                    <div class="space-y-3 mt-3">
                        @foreach ($this->comments() as $comment)
                            <div class="flex gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/15 flex items-center justify-center text-primary text-xs font-semibold shrink-0" aria-hidden="true">
                                    {{ strtoupper(substr($comment->user?->name ?? '?', 0, 1)) }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-medium">{{ $comment->user?->name }}</span>
                                        <span class="text-xs text-base-content/40">{{ $comment->created_at?->translatedFormat('Y/m/d H:i') }}</span>
                                    </div>
                                    <p class="text-sm mt-0.5 whitespace-pre-wrap">{{ $comment->body }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-base-content/40">هنوز نظری ثبت نشده.</p>
                        @endforeach
                    </div>

                    <textarea
                        wire:model="commentBody"
                        rows="2"
                        placeholder="نظر خود را بنویسید..."
                        class="textarea textarea-bordered input-sm w-full mt-3"
                        aria-label="نوشتن نظر"
                        @keydown.meta.enter.prevent="$wire.addComment()"
                        @keydown.ctrl.enter.prevent="$wire.addComment()"
                    ></textarea>
                    <div class="flex justify-end mt-2">
                        <button type="button" class="btn btn-primary btn-sm" wire:loading.attr="disabled" wire:click="addComment">ارسال نظر</button>
                    </div>
                </div>
            </div>
        </div>
    </aside>
</div>
