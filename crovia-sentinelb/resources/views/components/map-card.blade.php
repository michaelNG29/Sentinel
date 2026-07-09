@props([
    'title' => 'Carte des incidents',
    'subtitle' => 'Visualisez les evenements en cours sur le terrain',
    'mapId' => 'map-card',
    'height' => '460px',
    'imageUrl' => asset('images/public/field-response.png'),
    'legendItems' => [
        ['color' => 'bg-emerald-500', 'label' => 'Incident resolu'],
        ['color' => 'bg-amber-400', 'label' => 'En cours'],
        ['color' => 'bg-rose-500', 'label' => 'Urgent'],
    ],
])

@php
    $mapStyle = "height: {$height};";

    if ($imageUrl) {
        $mapStyle .= " background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.18), rgba(15, 23, 42, 0.42)), url('{$imageUrl}'); background-size: cover; background-position: center;";
    }
@endphp

<div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-[0_24px_70px_-30px_rgba(15,23,42,0.2)] transition hover:-translate-y-0.5 hover:shadow-[0_28px_90px_-36px_rgba(15,23,42,0.24)]">
    <div class="flex flex-col gap-6 p-6 sm:p-7">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-2">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-orange-600">{{ $subtitle }}</p>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $title }}</h2>
            </div>
            <div class="flex flex-wrap gap-3 text-sm text-slate-500">
                @foreach($legendItems as $item)
                    <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-2 text-slate-700">
                        <span class="h-2.5 w-2.5 rounded-full {{ $item['color'] }}"></span>
                        {{ $item['label'] }}
                    </span>
                @endforeach
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200/80">
            <div id="{{ $mapId }}" style="{{ $mapStyle }}" class="w-full bg-slate-100"></div>
        </div>
    </div>
</div>
