<div
    wire:island
    wire:key="kanban-column-{{ $project->getKey() }}-{{ $status->value }}"
    x-data="kanbanDrag()"
    class="kanban-column flex flex-col bg-base-100/60 rounded-box border border-base-300 flex-1 min-w-[17rem] max-w-[22rem]"
>
    {-- Column header --}
    <div class="flex items-center justify-between px-4 py-3 border-b border-base-300">
        <div class="flex items-center gap-2">
            <span class="badge badge-sm badge-ghost {{ $status->accentClass() }}">
                {{ $status->label() }}
            </span>
            <span class="text-xs text-base-content/50">{{ $total }}</span>
        </div>

        @if ($exceedsWip())
            <span class="badge badge-error badge-sm" title="limit WIP در حال تجاوز است">
                WIP: {{ $wipLimit() }}+
            </span>
        @elseif ($wipLimit() > 0)
            <span class="badge badge-ghost badge-sm text-base-content/50">WIP {{ $wipLimit() }}</span>
        @endif
    </div>

    {-- Column body --}
    <div
        x-ref="list"
        role="list"
        aria-label="{{ $status->label() }} column"
        class="flex-1 overflow-y-auto p-3 space-y-3 min-h-[12rem] custom-scrollbar"
    >
        @foreach ($tasks as $task)
            <div
                role="listitem"
                data-task-id="{{ $task->getKey() }}"
                class="kanban-card cursor-pointer rounded-lg border border-base-300 bg-base-100 p-3 shadow-sm hover:shadow-md hover:border-primary/40"
                @click="$wire.openTask('{{ $task->getKey() }}')"
            >
                <x-livewire.kanban.task-card :task="$task" />
            </div>
        @endforeach

        @if ($tasks->isEmpty())
            <div class="text-center text-sm text-base-content/40 py-8 border-2 border-dashed border-base-300 rounded-lg">
                هیچ وظیفه‌ای نیست
            </div>
        @endif

        @if ($hasMore)
            <button
                type="button"
                wire:loading.attr="disabled"
                wire:click="loadPage(false)"
                class="btn btn-ghost btn-sm w-full"
                aria-label="بارگذاری بیشتر"
            >
                بارگذاری أكثر
                <svg class="w-4 h-4 flip-x" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" /></svg>
            </button>
        @endif
    </div>
</div>
