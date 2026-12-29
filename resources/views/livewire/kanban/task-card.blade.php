<div class="space-y-2">
    {-- Title + priority --}
    <div class="flex items-start gap-2">
        <h3 class="font-medium text-sm leading-snug flex-1">{{ $task->title }}</h3>
        <span class="no-drag {{ $task->priority->badgeClass() }} mt-0.5 shrink-0">
            {{ $task->priority->label() }}
        </span>
    </div>

    @if ($task->description)
        <p class="text-xs text-base-content/50 line-clamp-2">{{ mb_substr($task->description, 0, 80) }}</p>
    @endif

    {-- Due date: red when overdue --}
    @if ($task->due_date)
        <div class="flex items-center gap-1.5 text-xs {{ $task->isOverdue() ? 'text-error font-medium' : 'text-base-content/50' }}">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            {{ $task->due_date->translatedFormat('Y/m/d') }}
            @if ($task->isOverdue())
                <span class="badge badge-error badge-xs">تأخیر</span>
            @endif
        </div>
    @endif

    {-- Footer: assignee, comments, checklist progress --}
    <div class="flex items-center justify-between pt-1">
        <div class="flex items-center gap-2">
            @if ($task->assignee)
                <span class="avatar" title="{{ $task->assignee->name }}">
                    <div class="w-6 h-6 rounded-full bg-primary/15 flex items-center justify-center text-primary text-xs font-semibold" aria-hidden="true">
                        {{ strtoupper(substr($task->assignee->name, 0, 1)) }}
                    </div>
                </span>
            @else
                <span class="w-6 inline-block" aria-hidden="true"></span>
            @endif

            @if ($task->comments_count > 0)
                <span class="text-xs text-base-content/40 flex items-center gap-1" title="تعداد نظرات">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4-.8L3 20l1.3-3.9A7.96 7.96 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                    {{ $task->comments_count }}
                </span>
            @endif
        </div>

        @if ($task->subtasks->count() > 0)
            @php
                $doneCount = $task->subtasks->where('is_done', true)->count();
            @endphp
            <div class="flex items-center gap-2 min-w-[6rem]">
                <progress
                    class="progress progress-primary progress-xs flex-1"
                    value="{{ (int) round(($doneCount / $task->subtasks->count()) * 100) }}"
                    max="100"
                    aria-label="پیشرفت چک‌لیست"
                ></progress>
                <span class="text-xs text-base-content/50">{{ $doneCount }}/{{ $task->subtasks->count() }}</span>
            </div>
        @endif
    </div>
</div>
