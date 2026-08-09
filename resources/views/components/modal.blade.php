@props(['show', 'title', 'maxWidth' => 'max-w-lg'])

<div
    x-show="{{ $show }}"
    x-cloak
    style="display: none"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
>
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="{{ $show }} = false"></div>
    <div
        @click.stop
        x-show="{{ $show }}"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        class="relative bg-white w-full {{ $maxWidth }} rounded-xl elevation-2 overflow-hidden max-h-[90vh] flex flex-col"
    >
        <div class="p-6 border-b border-outline-variant flex justify-between items-center shrink-0">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">{{ $title }}</h3>
            <button type="button" @click="{{ $show }} = false" class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-1 rounded-full transition-colors">close</button>
        </div>
        <div class="p-6 overflow-y-auto">
            {{ $slot }}
        </div>
    </div>
</div>
