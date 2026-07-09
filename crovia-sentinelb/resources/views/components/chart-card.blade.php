@props([
    'title' => 'Tendances des incidents',
    'subtitle' => 'Analyse des derniers événements signalés',
    'chartId' => 'chart-card',
    'footer' => null,
])

<div class="rounded-[2rem] border border-slate-200/80 bg-white/95 p-6 shadow-[0_30px_90px_-35px_rgba(15,23,42,0.18)] transition hover:-translate-y-0.5 hover:shadow-[0_35px_110px_-40px_rgba(15,23,42,0.2)] sm:p-7">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="space-y-2">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">{{ $subtitle }}</p>
            <h2 class="text-2xl font-semibold text-slate-900">{{ $title }}</h2>
        </div>
        <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-semibold text-slate-700">
            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
            Performance premium
        </div>
    </div>

    <div class="mt-6 min-h-[260px] rounded-[1.5rem] border border-slate-200/80 bg-slate-950/95 p-4 text-slate-50 shadow-inner sm:p-5">
        <div id="{{ $chartId }}" class="h-full w-full"></div>
    </div>

    @isset($footer)
        <div class="mt-6 rounded-[1.5rem] border border-slate-200/80 bg-slate-50/90 p-5 text-sm text-slate-600">
            {{ $footer }}
        </div>
    @endisset
</div>
