<div
    x-data="{ visible: false }"
    x-cloak
    wire:on:toast="show"
    wire:on:toast-expired="visible = false"
    x-init="setTimeout(() => visible = true, 10)"
    x-on:toast-expired="visible = false"
    class="fixed bottom-5 inset-x-0 flex justify-center z-[60] pointer-events-none"
>
    <div
        x-show="visible"
        x-transition
        :class="$wire.type === 'success' ? 'alert alert-success' : 'alert alert-info'"
        class="shadow-lg min-w-[14rem]"
        role="status"
    >
        <span x-text="$wire.message"></span>
    </div>
</div>
