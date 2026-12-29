<x-layout.app>
    <h1 class="text-2xl font-bold mb-6">داشبورد</h1>

    {-- KPI cards --}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <div class="text-xs text-base-content/50">پروژه‌ها</div>
                <div class="text-3xl font-bold mt-1">{{ $stats['projects_total'] }}</div>
                <div class="text-xs text-base-content/50 mt-1">{{ $stats['projects_active'] }} در جریان</div>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <div class="text-xs text-base-content/50">وظایف باز</div>
                <div class="text-3xl font-bold mt-1">{{ $stats['tasks_open'] }}</div>
                <div class="text-xs text-base-content/50 mt-1">در سه حالت اول</div>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <div class="text-xs text-base-content/50">وظایف تأخیر‌دار</div>
                <div class="text-3xl font-bold text-error mt-1">{{ $stats['tasks_overdue'] }}</div>
                <div class="text-xs text-base-content/50 mt-1">{{ $stats['projects_overdue'] }} پروژه مهلتِ گذشت‌شده</div>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <div class="text-xs text-base-content/50">تودوهای باز</div>
                <div class="text-3xl font-bold mt-1">{{ $stats['todos_open'] }}</div>
                <div class="text-xs text-base-content/50 mt-1">شخصی شما</div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        {-- Upcoming --}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <h2 class="font-semibold">وظایف پیش‌رو</h2>
                <ul class="mt-3 space-y-2">
                    @foreach ($upcomingTasks as $task)
                        <li class="flex items-center justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <p class="truncate">{{ $task->title }}</p>
                                <p class="text-xs text-base-content/50">
                                    {{ optional($task->due_date)->translatedFormat('Y/m/d') }}
                                    · {{ $task->priority->label() }}
                                </p>
                            </div>
                            <a href="{{ route('projects.show', $task->project_id) }}" class="badge badge-ghost badge-sm shrink-0">باز کردن</a>
                        </li>
                    @empty
                        <li class="text-sm text-base-content/40 py-4">وظیفه‌ای در مهلتِ آینده وجود ندارد.</li>
                    @endforeach
                </ul>
            </div>
        </div>

        {-- Overdue --}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <h2 class="font-semibold text-error">تأخیرها</h2>
                <ul class="mt-3 space-y-2">
                    @foreach ($overdueTasks as $task)
                        <li class="flex items-center justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <p class="truncate">{{ $task->title }}</p>
                                <p class="text-xs text-base-content/50">
                                    {{ optional($task->due_date)->translatedFormat('Y/m/d') }}
                                    · {{ $task->priority->label() }}
                                </p>
                            </div>
                            <a href="{{ route('projects.show', $task->project_id) }}" class="badge badge-error badge-sm shrink-0">تأخیر</a>
                        </li>
                    @empty
                        <li class="text-sm text-base-content/40 py-4">خوشحال‌کننده است: هیچ وظیفه‌ای تأخیر ندارد.</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-layout.app>
