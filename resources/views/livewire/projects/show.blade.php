<x-layout.app>
    {{-- Header --}}
    <div wire:on:task-open="handleTaskOpen" class="flex flex-wrap items-start justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('projects.index') }}" class="link link-hover text-sm mb-1 inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                پروژه‌ها
            </a>
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl font-bold">{{ $project->name }}</h1>
                <span class="{{ $project->status->badgeClass() }}">{{ $project->status->label() }}</span>
                @if ($project->isOverdue())
                    <span class="badge badge-error badge-sm">مهلتِ گذشت‌شده</span>
                @endif
            </div>

            @if ($project->description)
                <p class="text-base-content/60 mt-1 max-w-2xl">{{ $project->description }}</p>
            @endif

            <div class="flex items-center gap-4 mt-3 text-sm text-base-content/50 flex-wrap">
                <span>از: {{ optional($project->start_date)->translatedFormat('Y/m/d') ?? '—' }}</span>
                <span>تا: {{ optional($project->due_date)->translatedFormat('Y/m/d') ?? '—' }}</span>
            </div>

            <div class="flex items-center gap-2 mt-3">
                <div class="avatar-group">
                    @foreach ($project->members as $member)
                        <span class="avatar" title="{{ $member->user?->name }}">
                            <div class="w-7 h-7 rounded-full bg-primary/15 flex items-center justify-center text-primary text-xs font-semibold" aria-hidden="true">
                                {{ strtoupper(substr($member->user?->name ?? '?', 0, 1)) }}
                            </div>
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            @if ($isManager)
                <div class="dropdown">
                    <button type="button" class="btn btn-sm btn-outline" aria-expanded="false">
                        {{ $project->status->label() }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <ul tabindex="0" class="menu menu-sm dropdown-content mt-2 z-50 p-2 shadow-lg bg-base-100 rounded-box w-44">
                        @foreach (\App\Enums\ProjectStatus::cases() as $status)
                            <li>
                                <button
                                    type="button"
                                    wire:click="updateStatus(App\Enums\ProjectStatus::{{ $status->name }})"
                                    class="menu-item {{ $project->status === $status ? 'menu-active' : '' }}"
                                >{{ $status->label() }}</button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <livewire:tasks.create-task-modal :project="$project" />
        </div>
    </div>

    {-- Stats strip --}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        @foreach ($boardStats as $status => $count)
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="text-xs text-base-content/50">{{ \App\Enums\TaskStatus::fromValue($status)->label() }}</div>
                    <div class="text-2xl font-bold">{{ $count }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {-- Kanban board: each column is an independent Livewire 4 island --}
    <div class="flex gap-4 overflow-x-auto pb-4" style="min-height: 60vh">
        @foreach (\App\Enums\TaskStatus::cases() as $status)
            <livewire:kanban.column
                :project="$project"
                :status="$status"
                wire:island
                key="column-{{ $status->value }}"
                wire:on:kanban-moved="reloadOnKanbanMoved"
            />
        @endforeach
    </div>

    {-- Task detail drawer (island, mounted on demand) --}
    @if ($this->openTaskId)
        @php
            $openTask = \App\Models\Task::with(['assignee', 'project'])->find($this->openTaskId);
        @endphp
        @if ($openTask)
            <livewire:tasks.task-detail :task="$openTask" wire:island key="task-detail-{{ $openTask->getKey() }}" />
        @endif
    @endif
</x-layout.app>
