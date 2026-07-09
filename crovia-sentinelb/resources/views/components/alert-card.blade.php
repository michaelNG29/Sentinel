@props([
    'title' => 'Alerte de securite',
    'description' => 'Aucune description disponible pour le moment.',
    'time' => 'A l instant',
    'actionLabel' => 'Voir plus',
    'actionUrl' => '#',
    'imageUrl' => null,
    'tone' => 'emerald',
])

@php
    $tones = [
        'emerald' => ['border' => 'border-emerald-200', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'dot' => 'bg-emerald-500'],
        'orange' => ['border' => 'border-orange-200', 'bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'dot' => 'bg-orange-500'],
        'rose' => ['border' => 'border-rose-200', 'bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'dot' => 'bg-rose-500'],
    ];

    $toneClasses = $tones[$tone] ?? $tones['emerald'];
@endphp

<div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-[0_24px_70px_-30px_rgba(15,23,42,0.25)] backdrop-blur-xl">
    @if($imageUrl)
        <img src="{{ $imageUrl }}" alt="{{ $title }}" class="h-44 w-full object-cover" />
    @endif

    <div class="p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 rounded-full border {{ $toneClasses['border'] }} {{ $toneClasses['bg'] }} px-3 py-1 text-sm font-medium {{ $toneClasses['text'] }}">
                    <span class="h-2.5 w-2.5 rounded-full {{ $toneClasses['dot'] }}"></span>
                    Alerte active
                </div>
                <h3 class="text-xl font-semibold tracking-tight text-slate-900">
                    {{ $title }}
                </h3>
                <p class="max-w-2xl text-sm leading-7 text-slate-600">
                    {{ $description }}
                </p>
            </div>

            <div class="flex flex-col items-start gap-3 sm:items-end">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 shadow-sm">
                    <p class="font-medium text-slate-900">{{ $time }}</p>
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Derniere mise a jour</p>
                </div>
                <a href="{{ $actionUrl }}" class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                    {{ $actionLabel }}
                </a>
            </div>
        </div>
    </div>
</div>
