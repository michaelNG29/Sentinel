@props([
    'vehicle' => 'Ambulance',
    'status' => 'Disponible',
    'location' => 'Emplacement actuel',
    'eta' => '00 min',
    'driver' => 'Nom du conducteur',
    'contact' => null,
    'detailsUrl' => null,
])

<div class="overflow-hidden rounded-[2rem] border border-slate-200/80 bg-white/95 p-6 shadow-[0_30px_90px_-35px_rgba(15,23,42,0.18)] transition hover:-translate-y-0.5 hover:shadow-[0_35px_110px_-40px_rgba(15,23,42,0.2)] sm:p-7">
    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
        <div class="space-y-4">
            <div class="inline-flex items-center gap-3 rounded-full bg-sky-50 px-3 py-2 text-sm font-semibold text-sky-700">
                <span class="h-2.5 w-2.5 rounded-full bg-sky-500"></span>
                {{ $status }}
            </div>

            <div class="space-y-2">
                <h3 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $vehicle }}</h3>
                <p class="text-sm leading-7 text-slate-600">{{ $location }}</p>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-3">
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 text-slate-700">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Arrivée</p>
                <p class="mt-2 font-semibold text-slate-900">{{ $eta }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 text-slate-700">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Conducteur</p>
                <p class="mt-2 font-semibold text-slate-900">{{ $driver }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 text-slate-700">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Contact</p>
                <p class="mt-2 font-semibold text-slate-900">{{ $contact ?? 'Non renseigné' }}</p>
            </div>
        </div>
    </div>

    @if($detailsUrl)
        <div class="mt-6 flex flex-wrap items-center gap-3">
            <a href="{{ $detailsUrl }}" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                Voir les détails
            </a>
            <span class="text-sm text-slate-500">Accédez à la fiche de l’ambulance et suivez sa prochaine mission.</span>
        </div>
    @endif
</div>
