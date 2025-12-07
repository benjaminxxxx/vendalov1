@props(['id', 'maxWidth'])

@php
$id = $id ?? md5($attributes->wire('model'));

$maxWidthMap = [
    'sm'      => 'sm:max-w-sm',
    'md'      => 'sm:max-w-md',
    'lg'      => 'sm:max-w-lg',
    'xl'      => 'sm:max-w-xl',
    '2xl'     => 'sm:max-w-2xl',
    'full'    => 'sm:max-w-full lg:max-w-screen-lg',
    'complete'=> 'w-full h-full max-w-none max-h-none', // ⬅ full real
];

$maxWidthParam = $maxWidth ?? '2xl';
$maxWidth = $maxWidthMap[$maxWidthParam];
$isComplete = $maxWidthParam === 'complete';
@endphp

<div
    x-data="{ show: @entangle($attributes->wire('model')).live }"
    x-on:close.stop="show = false"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    id="{{ $id }}"
    class="fixed inset-0 z-[99] flex items-start justify-center {{ $isComplete ? 'p-0' : 'px-4 py-6 sm:px-0' }}"
    style="display: none;"
>

    {{-- OVERLAY --}}
    <div
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/70"
        x-on:click="show = false"
    ></div>

    {{-- CONTENIDO DEL MODAL --}}
    <div
        x-show="show"
        x-on:click.stop
        x-trap.inert.noscroll="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="
            relative z-[100] 
            bg-white dark:bg-gray-800 
            shadow-xl 
            {{ $isComplete ? 'w-full h-full rounded-none overflow-auto' : 'rounded-lg ' . $maxWidth . ' w-full' }}
        "
    >
        {{ $slot }}
    </div>

</div>
