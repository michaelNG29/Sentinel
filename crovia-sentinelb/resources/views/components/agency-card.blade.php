@props([
    'name' => 'Agence de secours',
    'description' => 'Description rapide de l’agence',
    'type' => 'Sécurité',
    'coverage' => 'Zone couverte',
    'contact' => null,
    'teams' => [],
    'detailsUrl' => null,
])

<div class="overflow-hidden rounded-[2rem] border border-slate-200/80 bg-white/95 p-6 shadow-[0_30px_90px_-35px_rgba(15,23,42,0.18)] transition hover:-translate-y-0.5 hover:shadow-[0_35px_110px_-40px_rgba(15,23,42,0.2)] sm:p-7">
    <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
        <div class="space-y-4">
            <div class="inline-flex items-center gap-3 rounded-full bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700">
                <span class="h-2.5 w-2.5 rounded-full bg-indigo-500"></span>
                {{ $type }}
            </div>

            <div class="space-y-2">
                <h3 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $name }}</h3>
                <p class="max-w-2xl text-sm leading-7 text-slate-600">{{ $description }}</p>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 text-slate-700">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Couverture</p>
                <p class="mt-2 font-semibold text-slate-900">{{ $coverage }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 text-slate-700">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Contact</p>
                <p class="mt-2 font-semibold text-slate-900">{{ $contact ?? 'Non renseigné' }}</p>
            </div>
        </div>
    </div>

    <div class="mt-6 space-y-5 rounded-[1.75rem] border border-slate-200 bg-slate-50 p-5">
        <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Équipes</p>
        @if(count($teams))
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach($teams as $team)
                    <div class="rounded-3xl bg-white px-4 py-3 text-sm font-medium text-slate-800 shadow-sm">{{ $team }}</div>
                @endforeach
            </div>
        @else
            <p class="text-sm leading-7 text-slate-600">Aucune équipe listée pour le moment.</p>
        @endif
    </div>

    @if($detailsUrl)
        <div class="mt-6 flex flex-wrap items-center gap-3">
            <a href="{{ $detailsUrl }}" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                Voir l’agence
            </a>
            <span class="text-sm text-slate-500">Accédez aux missions et informations opérationnelles.</span>
        </div>
    @endif
</div>
