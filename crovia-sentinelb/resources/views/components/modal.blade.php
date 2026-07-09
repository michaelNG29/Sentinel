@props([
    'id' => 'modal',
    'title' => 'Modal',
    'size' => 'md',
    'showCloseButton' => true,
    'closeLabel' => 'Fermer',
    'overlayClass' => '',
    'panelClass' => '',
    'headerClass' => '',
    'bodyClass' => '',
    'footerClass' => '',
])

@php
    $sizeClasses = [
        'sm' => 'max-w-md',
        'md' => 'max-w-2xl',
        'lg' => 'max-w-4xl',
        'xl' => 'max-w-6xl',
    ];

    $panelSizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];
@endphp

<div
    x-data="{ open: false }"
    x-show="open"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 hidden"
    id="{{ $id }}"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
>
    <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm {{ $overlayClass }}"></div>

    <div class="fixed inset-0 flex items-center justify-center p-4 sm:p-6">
        <div class="w-full {{ $panelSizeClass }} rounded-[1.75rem] border border-slate-200/80 bg-white shadow-[0_30px_90px_-25px_rgba(15,23,42,0.45)] {{ $panelClass }}">
            @if ($showCloseButton || $title)
                <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-6 py-5 {{ $headerClass }}">
                    <div>
                        <h3 id="{{ $id }}-title" class="text-lg font-semibold text-slate-900">{{ $title }}</h3>
                        @if(isset($subtitle))
                            <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
                        @endif
                    </div>

                    @if ($showCloseButton)
                        <button
                            type="button"
                            @click="open = false"
                            class="rounded-full p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-900"
                            aria-label="{{ $closeLabel }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif
                </div>
            @endif

            <div class="px-6 py-6 {{ $bodyClass }}">
                {{ $slot }}
            </div>

            @if (isset($footer))
                <div class="border-t border-slate-200 px-6 py-5 {{ $footerClass }}">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>
