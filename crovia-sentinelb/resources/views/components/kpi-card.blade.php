@props([
    'label' => 'Indicateur clé',
    'value' => '0',
    'trend' => null,
    'trendLabel' => null,
    'icon' => null,
    'color' => 'slate',
    'description' => null,
])

@php
    $colorStyles = [
        'slate' => 'bg-slate-900 text-white',
        'emerald' => 'bg-emerald-600 text-white',
        'cyan' => 'bg-cyan-600 text-white',
        'amber' => 'bg-amber-500 text-slate-900',
        'rose' => 'bg-rose-500 text-white',
    ];

    $bgClass = $colorStyles[$color] ?? $colorStyles['slate'];
@endphp

<div class="rounded-[2rem] border border-slate-200/80 bg-white/95 p-6 shadow-[0_30px_90px_-35px_rgba(15,23,42,0.18)] transition hover:-translate-y-0.5 hover:shadow-[0_35px_110px_-40px_rgba(15,23,42,0.2)] sm:p-7">
    <div class="flex items-start justify-between gap-4">
        <div class="space-y-3">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-500">{{ $label }}</p>
            <div class="flex items-end gap-3">
                <span class="text-4xl font-semibold text-slate-900">{{ $value }}</span>
                @if($trend)
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-slate-700">
                        {{ $trend }}
                    </span>
                @endif
            </div>
            @if($description)
                <p class="max-w-xl text-sm leading-7 text-slate-600">{{ $description }}</p>
            @endif
        </div>

        <div class="flex h-14 w-14 items-center justify-center rounded-3xl {{ $bgClass }} shadow-lg shadow-slate-900/10">
            @if($icon)
                {!! $icon !!}
            @else
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20v-6" />
                    <path d="M12 10V4" />
                    <path d="M4 12h16" />
                </svg>
            @endif
        </div>
    </div>

    @if($trendLabel)
        <div class="mt-6 rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
            {{ $trendLabel }}
        </div>
    @endif
</div>
