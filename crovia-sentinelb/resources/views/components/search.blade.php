@props([
    'action' => '#',
    'placeholder' => 'Rechercher un incident, une agence ou une zone',
    'buttonLabel' => 'Rechercher',
    'value' => '',
])

@php
    $inputId = 'search-input-' . uniqid();
@endphp

<form action="{{ $action }}" method="GET" class="rounded-3xl border border-slate-200/90 bg-white/95 p-4 shadow-[0_24px_70px_-30px_rgba(15,23,42,0.2)] transition hover:-translate-y-0.5 hover:shadow-[0_28px_90px_-36px_rgba(15,23,42,0.18)] sm:p-5">
    <div class="grid gap-4 sm:flex sm:items-center">
        <label for="{{ $inputId }}" class="sr-only">Rechercher</label>
        <div class="flex-1 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 shadow-inner">
            <input
                id="{{ $inputId }}"
                type="search"
                name="q"
                value="{{ old('q', $value) }}"
                placeholder="{{ $placeholder }}"
                class="w-full border-0 bg-transparent text-sm text-slate-900 outline-none placeholder:text-slate-400"
            />
        </div>

        <button type="submit" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
            {{ $buttonLabel }}
        </button>
    </div>

    <div class="mt-4 grid gap-3 sm:grid-cols-3">
        <span class="inline-flex items-center rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-600">
            <svg class="mr-2 h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            Recherche metier
        </span>
        <span class="inline-flex items-center rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-600">
            <svg class="mr-2 h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            Incidents et agences
        </span>
        <span class="inline-flex items-center rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-600">
            <svg class="mr-2 h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6v6l4 2"/><circle cx="12" cy="12" r="10"/></svg>
            Resultats instantanes
        </span>
    </div>
</form>
