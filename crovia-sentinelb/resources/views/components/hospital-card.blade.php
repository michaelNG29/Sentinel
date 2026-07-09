@props([
    'name' => 'Centre hospitalier',
    'address' => 'Adresse complète de l’hôpital',
    'status' => 'Ouvert',
    'capacity' => 'Capacité disponible',
    'services' => [],
    'contact' => null,
    'mapUrl' => null,
])

<div class="overflow-hidden rounded-[2rem] border border-slate-200/80 bg-white/95 p-6 shadow-[0_30px_90px_-35px_rgba(15,23,42,0.18)] transition hover:-translate-y-0.5 hover:shadow-[0_35px_110px_-40px_rgba(15,23,42,0.2)] sm:p-7">
    <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
        <div class="space-y-4">
            <div class="inline-flex items-center gap-3 rounded-full bg-emerald-50 px-3 py-2 text-sm font-semibold text-emerald-700">
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                {{ $status }}
            </div>

            <div class="space-y-2">
                <h3 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $name }}</h3>
                <p class="max-w-2xl text-sm leading-7 text-slate-600">{{ $address }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3 text-sm text-slate-500 sm:text-right">
            <div class="rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3">
                <p class="uppercase tracking-[0.25em] text-[0.65rem] text-slate-500">Capacité</p>
                <p class="mt-2 text-base font-semibold text-slate-900">{{ $capacity }}</p>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-[1.3fr_0.7fr]">
        <div class="space-y-5 rounded-[1.75rem] border border-slate-200 bg-slate-50 p-5">
            <div class="space-y-3">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Services disponibles</p>

                @if(count($services))
                    <ul class="grid gap-3 sm:grid-cols-2">
                        @foreach($services as $service)
                            <li class="rounded-3xl bg-white px-4 py-3 text-sm font-medium text-slate-800 shadow-sm">{{ $service }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm leading-7 text-slate-600">Aucun service détaillé pour le moment.</p>
                @endif
            </div>

            @if($contact)
                <div class="rounded-3xl border border-slate-200 bg-white p-4">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Contact</p>
                    <p class="mt-3 text-sm leading-7 text-slate-700">{{ $contact }}</p>
                </div>
            @endif
        </div>

        <div class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Position</p>
            <div class="mt-4 h-52 overflow-hidden rounded-[1.5rem] bg-slate-100">
                @if($mapUrl)
                    <iframe src="{{ $mapUrl }}" class="h-full w-full border-0" loading="lazy"></iframe>
                @else
                    <div class="flex h-full items-center justify-center px-4 text-center text-sm text-slate-500">
                        Carte non disponible pour cet établissement.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
