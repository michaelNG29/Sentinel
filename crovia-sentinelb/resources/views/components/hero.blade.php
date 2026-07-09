@props([
    'eyebrow' => 'Surveillance citoyenne',
    'title' => 'Protegez votre communaute avec des alertes en temps reel',
    'subtitle' => 'Crovia Sentinel connecte les citoyens, les agences et les equipes de reponse pour une detection rapide, une coordination fluide et des interventions efficaces.',
    'primaryLabel' => 'Signaler un incident',
    'primaryUrl' => route('report.create'),
    'secondaryLabel' => 'Voir la carte',
    'secondaryUrl' => route('map.index'),
    'imageUrl' => asset('images/public/hero-command-center.png'),
    'metrics' => [],
    'highlights' => [],
])

@php
    $metrics = count($metrics) ? $metrics : [
        ['value' => 0, 'label' => 'Incidents actifs'],
        ['value' => 0, 'label' => 'Alertes SOS'],
        ['value' => '0%', 'label' => 'Resolution'],
    ];

    $highlights = count($highlights) ? $highlights : [
        ['label' => 'Agences connectees', 'value' => 0],
        ['label' => 'Ambulances disponibles', 'value' => 0],
    ];
@endphp

<section
    class="relative isolate overflow-hidden rounded-3xl border border-slate-200/80 bg-slate-950 px-6 py-10 shadow-[0_28px_90px_-34px_rgba(15,23,42,0.42)] sm:px-8 sm:py-12 lg:min-h-[540px] lg:px-10 lg:py-14"
    style="background-image: linear-gradient(90deg, rgba(2, 6, 23, 0.92) 0%, rgba(15, 23, 42, 0.82) 42%, rgba(15, 23, 42, 0.28) 100%), url('{{ $imageUrl }}'); background-size: cover; background-position: center;"
>
    <div class="relative z-10 flex min-h-[460px] flex-col justify-between gap-10">
        <div class="max-w-3xl space-y-6">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-sm font-semibold text-orange-100 backdrop-blur">
                <span class="h-2.5 w-2.5 rounded-full bg-orange-500"></span>
                {{ $eyebrow }}
            </span>

            <div class="space-y-4">
                <h1 class="max-w-4xl text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    {{ $title }}
                </h1>

                <p class="max-w-2xl text-base leading-8 text-slate-200 sm:text-lg">
                    {{ $subtitle }}
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="{{ $primaryUrl }}" class="inline-flex items-center justify-center rounded-full bg-orange-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-orange-950/20 transition hover:bg-orange-600">
                    {{ $primaryLabel }}
                </a>
                <a href="{{ $secondaryUrl }}" class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/10 px-6 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                    {{ $secondaryLabel }}
                </a>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-[1fr_0.85fr] lg:items-end">
            <div class="grid gap-3 sm:grid-cols-3">
                @foreach($metrics as $metric)
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-4 text-white shadow-sm backdrop-blur">
                        <p class="text-3xl font-semibold">{{ data_get($metric, 'value') }}</p>
                        <p class="mt-1 text-sm text-slate-200">{{ data_get($metric, 'label') }}</p>
                    </div>
                @endforeach
            </div>

            <div class="rounded-2xl border border-white/15 bg-white/10 p-5 text-white backdrop-blur">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-orange-100">Coordination</p>
                <div class="mt-4 grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
                    @foreach($highlights as $highlight)
                        <div class="flex items-center justify-between gap-3 border-b border-white/10 pb-3 last:border-b-0 last:pb-0">
                            <span class="text-sm text-slate-200">{{ data_get($highlight, 'label') }}</span>
                            <span class="text-lg font-semibold text-white">{{ data_get($highlight, 'value') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
