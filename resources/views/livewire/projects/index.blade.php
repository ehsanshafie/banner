<x-layout.app>
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <h1 class="text-2xl font-bold">پروژه‌ها</h1>
        <button type="button" class="btn btn-primary btn-sm" wire:click="showCreate = true">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            پروژه جدید
        </button>
    </div>

    {-- Filters --}
    <div class="flex gap-3 mb-6 flex-wrap">
        <div class="input input-bordered input-sm flex-1 min-w-[16rem]">
            <span class="w-10 flex justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </span>
            <input type="search" wire:model.debounce.300ms="search" placeholder="جستجوی پروژه..." aria-label="جستجو" />
        </div>

        <div class="join">
            <button type="button" class="btn btn-sm join-item {{ $statusFilter === null ? 'btn-primary' : 'btn-outline' }}" wire:click="setStatusFilter(null)">همه</button>
            @foreach (\App\Enums\ProjectStatus::cases() as $status)
                <button
                    type="button"
                    class="btn btn-sm join-item {{ $statusFilter === $status ? 'btn-primary' : 'btn-outline' }}"
                    wire:click="setStatusFilter('{{ $status->value }}')"
                >{{ $status->label() }}</button>
            @endforeach
        </div>
    </div>

    {{-- Project grid --}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($projects as $project)
            <a
                href="{{ route('projects.show', $project) }}"
                class="card bg-base-100 shadow-sm hover:shadow-md hover:border-primary/40 transition-shadow card-bordered"
            >
                <div class="card-body p-5">
                    <div class="flex items-start justify-between">
                        <h2 class="font-semibold text-lg flex-1">{{ $project->name }}</h2>
                        <span class="{{ $project->status->badgeClass() }}">{{ $project->status->label() }}</span>
                    </div>

                    @if ($project->description)
                        <p class="text-sm text-base-content/60 line-clamp-2 mt-2">{{ $project->description }}</p>
                    @endif

                    <div class="flex items-center justify-between mt-4 text-xs text-base-content/50">
                        <span>
                            {{ $project->tasks()->count() }} وظیفه
                            · {{ $project->members()->count() + 1 }} عضو
                        </span>
                        <span class="{{ $project->isOverdue() ? 'text-error font-medium' : '' }}">
                            {{ optional($project->due_date)->translatedFormat('Y/m/d') ?? '—' }}
                        </span>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-20">
                <p class="text-base-content/40">پروژهٔ مدنظر یافت نشد.</p>
            </div>
        @endforeach
    </div>

    {-- Create project modal --}
    <div
        x-data="{}"
        x-cloak
        x-show="$wire.showCreate"
        x-transition
        wire:key="project-create-modal"
        class="modal modal-bottom sm:modal-middle"
        aria-modal="true"
        aria-labelledby="project-create-title"
    >
        <div class="modal-box">
            <h2 id="project-create-title" class="font-bold text-lg">پروژهٔ جدید</h2>
            <form wire:submit="create" wire:key="project-create-form" class="mt-4 space-y-4">
                <div>
                    <label class="label" for="p-name"><span class="label-text">نام پروژه</span></label>
                    <input id="p-name" type="text" wire:model="newName" maxlength="150"
                        class="input input-bordered w-full" aria-required="true" />
                    @error('newName') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="p-desc"><span class="label-text">توضیحات</span></label>
                    <textarea id="p-desc" wire:model="newDescription" rows="3"
                        class="textarea textarea-bordered w-full"></textarea>
                </div>
                <div>
                    <label class="label" for="p-due"><span class="label-text">مهلت پایان</span></label>
                    <input id="p-due" type="date" wire:model="newDueDate" class="input input-bordered w-full" />
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" class="btn btn-ghost btn-sm" x-on:click="$wire.showCreate = false">انصراف</button>
                    <button type="submit" class="btn btn-primary btn-sm" wire:loading.attr="disabled">ایجاد</button>
                </div>
            </form>
        </div>
        <label class="modal-backdrop" x-on:click="$wire.showCreate = false"></label>
    </div>
</x-layout.app>
