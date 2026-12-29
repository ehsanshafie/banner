<div x-data="{ open: false }" x-cloak>
    <button
        type="button"
        class="btn btn-primary btn-sm"
        x-on:click="open = true"
        aria-label="ایجاد وظیفه با زبان طبیعی"
    >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        افزودن وظیفه (زبان طبیعی)
    </button>

    <div
        x-show="open"
        x-transition
        x-cloak
        class="modal modal-bottom sm:modal-middle"
        aria-modal="true"
        aria-labelledby="nl-title"
    >
        <div class="modal-box">
            <h2 id="nl-title" class="font-bold text-lg">ایجاد وظیفه از زبان طبیعی</h2>
            <p class="text-sm text-base-content/50 mt-1">
                یک جمله بنویسید؛ عنوان، موعد مقرر و اولویت به‌صورت خودکار استخراج می‌شوند.
            </p>

            <label class="label mt-4" for="nl-input">
                <span class="label-text">متن وظیفه</span>
            </label>
            <textarea
                id="nl-input"
                x-model="$wire.input"
                placeholder="مثلاً: فردا جلسه با تیم بازاریابی، فوق‌أولویت"
                aria-label="متن زبان طبیعی"
                class="textarea textarea-bordered w-full"
                rows="3"
            ></textarea>

            <div class="flex justify-end gap-2 mt-3">
                <button type="button" class="btn btn-ghost btn-sm" x-on:click="open = false">بستن</button>
                <button type="button" class="btn btn-outline btn-sm" wire:loading.attr="disabled" wire:click="parse">
                    تفسیر و پیش‌نمایش
                </button>
            </div>

            @if ($intent !== null)
                {{-- Transparency & Control: show exactly what was understood --}}
                <div class="mt-4 rounded-box border border-base-300 bg-base-200/60 p-4" role="group" aria-label="پیش‌نمایش تفسیر">
                    <div class="text-xs font-semibold uppercase tracking-wide text-base-content/50 mb-2">
                        چی دیدم؟
                    </div>
                    <dl class="grid grid-cols-2 gap-2 text-sm">
                        <div>
                            <dt class="text-base-content/50">عنوان</dt>
                            <dd class="font-medium" @keydown.ctrl.enter.prevent="$wire.confirm()">{{ $intent->title }}</dd>
                        </div>
                        <div>
                            <dt class="text-base-content/50">موعد مقرر</dt>
                            <dd class="font-medium">
                                {{ $intent->dueDate ? $intent->dueDate->translatedFormat('Y/m/d') : '—' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-base-content/50">اولویت</dt>
                            <dd class="font-medium">
                                @if ($intent->priority)
                                    {{ $intent->priority->label() }}
                                @else
                                    {'متوسط (پیش‌فرض)'}
                                @endif
                            </dd>
                        </div>
                    </dl>

                    @if ($intent->hasWarnings())
                        <ul class="mt-3 space-y-1" role="status">
                            @foreach ($intent->warnings as $warning)
                                <li class="text-xs text-warning flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    {{ $warning }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="flex justify-end gap-2 mt-3">
                    <button type="button" class="btn btn-ghost btn-sm" x-on:click="open = false">انصراف</button>
                    <button type="button" class="btn btn-primary btn-sm" wire:loading.attr="disabled" wire:click="confirm">
                        ایجاد وظیفه
                    </button>
                </div>
            @endif
        </div>

        <label for="nl-input" class="modal-backdrop" x-on:click="open = false"></label>
    </div>
</div>
