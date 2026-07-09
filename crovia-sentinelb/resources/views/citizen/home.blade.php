@extends('layouts.citizen')

@section('title', 'Accueil - Crovia Sentinel')

@section('content')
@php
    $latestAlert = $alerts->first();
    $alertTitle = $latestAlert
        ? 'Alerte ' . \Illuminate\Support\Str::headline($latestAlert->emergency_type)
        : ($latestReport?->title ?? 'Alerte prioritaire');
    $alertDescription = $latestAlert
        ? 'Une alerte SOS est en attente de traitement par les agents.'
        : ($latestReport?->description ? \Illuminate\Support\Str::limit($latestReport->description, 130) : 'Les operations et signalements citoyens sont centralises pour accelerer la verification.');
    $alertTime = $latestAlert?->created_at?->diffForHumans() ?? $latestReport?->created_at?->diffForHumans() ?? 'A l instant';
@endphp

<div class="space-y-8">
    <x-hero
        eyebrow="Plateforme nationale de vigilance"
        title="Coordonnez les alertes, incidents et secours depuis une seule source fiable."
        subtitle="Crovia Sentinel relie les signalements citoyens, les agences, les zones a risque et les moyens de secours pour rendre chaque intervention plus lisible."
        primary-label="Signaler un incident"
        primary-url="{{ route('report.create') }}"
        secondary-label="Voir la carte"
        secondary-url="{{ route('map.index') }}"
        image-url="{{ asset('images/public/hero-command-center.png') }}"
        :metrics="$heroMetrics"
        :highlights="$heroHighlights"
    />

    <div class="grid gap-6 lg:grid-cols-4">
        <x-kpi-card label="Incidents actifs" :value="$incidentCount ?? 0" :trend="($activeAlertCount ?? 0) . ' SOS'" color="rose" description="Evenements non resolus suivis par la plateforme" />
        <x-kpi-card label="Rapports citoyens" :value="$reportCount ?? 0" trend="A verifier" color="amber" description="Signalements recus avant qualification operationnelle" />
        <x-kpi-card label="Agences partenaires" :value="$agencies ?? 0" trend="24/7" color="slate" description="Equipes mobilisables selon leur zone" />
        <x-kpi-card label="Resolution" :value="($resolvedRate ?? 0) . '%'" :trend="$resolvedCount . ' clos'" color="emerald" description="Incidents clotures dans la base" />
    </div>

    <section class="space-y-4">
        <x-section-title
            eyebrow="Modules publics"
            title="Toutes les donnees utiles chargees depuis la base"
            description="Chaque bloc public est relie aux donnees metier: incidents, SOS, agences, secours, risques et dossiers de recherche."
        />

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach([
                ['label' => 'Incidents', 'value' => $incidentCount ?? 0, 'url' => route('public.incidents'), 'tone' => 'border-rose-200 bg-rose-50 text-rose-800'],
                ['label' => 'Alertes SOS', 'value' => $activeAlertCount ?? 0, 'url' => route('public.alerts'), 'tone' => 'border-red-200 bg-red-50 text-red-800'],
                ['label' => 'Agences', 'value' => $agencies ?? 0, 'url' => route('public.agencies'), 'tone' => 'border-blue-200 bg-blue-50 text-blue-800'],
                ['label' => 'Hopitaux', 'value' => $hospitalCount ?? 0, 'url' => route('public.hospitals'), 'tone' => 'border-emerald-200 bg-emerald-50 text-emerald-800'],
                ['label' => 'Ambulances', 'value' => $availableAmbulanceCount ?? 0, 'url' => route('public.ambulances'), 'tone' => 'border-sky-200 bg-sky-50 text-sky-800'],
                ['label' => 'Zones a risque', 'value' => $riskZoneCount ?? 0, 'url' => route('public.risk-zones'), 'tone' => 'border-orange-200 bg-orange-50 text-orange-800'],
                ['label' => 'Personnes disparues', 'value' => $missingPersons->count(), 'url' => route('public.missing'), 'tone' => 'border-slate-200 bg-slate-50 text-slate-800'],
                ['label' => 'Carte operationnelle', 'value' => count($mapMarkers ?? []), 'url' => route('map.index'), 'tone' => 'border-indigo-200 bg-indigo-50 text-indigo-800'],
            ] as $module)
                <a href="{{ $module['url'] }}" class="rounded-3xl border p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg {{ $module['tone'] }}">
                    <span class="text-sm font-semibold">{{ $module['label'] }}</span>
                    <span class="mt-3 block text-3xl font-semibold">{{ $module['value'] }}</span>
                    <span class="mt-2 block text-sm opacity-80">Ouvrir le module</span>
                </a>
            @endforeach
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
        <div class="space-y-6">
            <x-section-title
                eyebrow="Surveillance en direct"
                title="Vue d'ensemble du territoire"
                description="Les derniers incidents, rapports et moyens de reponse sont reunis dans un espace public lisible."
            />

            <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-5 shadow-[0_20px_60px_-25px_rgba(15,23,42,0.24)] backdrop-blur-xl">
                <x-search action="{{ route('map.index') }}" placeholder="Rechercher un incident, un quartier ou une agence" button-label="Rechercher" />
            </div>

            <div class="space-y-4">
                @forelse($incidents as $incident)
                    @php
                        $category = $incident->relationLoaded('category') ? $incident->category?->name : null;
                        $location = $incident->relationLoaded('location') ? $incident->location : null;
                        $assignedAgency = $incident->relationLoaded('dispatches') ? $incident->dispatches->first()?->agency?->name : null;
                        $reportedAt = $incident->reported_at ?? $incident->created_at;
                    @endphp
                    <x-incident-card
                        title="{{ $incident->title ?? 'Incident en cours' }}"
                        description="{{ \Illuminate\Support\Str::limit($incident->description ?? 'Aucune description disponible.', 140) }}"
                        category="{{ $category ?? 'Categorie' }}"
                        status="{{ $incident->status ?? 'pending' }}"
                        severity="{{ $incident->severity ?? 'medium' }}"
                        reported-at="{{ $reportedAt?->translatedFormat('d M Y') ?? 'A l instant' }}"
                        location="{{ $location?->address ?? 'Localisation a confirmer' }}"
                        assigned-agency="{{ $assignedAgency }}"
                        action-url="{{ route('map.index') }}"
                    />
                @empty
                    <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50/70 p-8 text-center text-sm text-slate-500">
                        Aucun incident n'a encore ete signale.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <x-map-card title="Cartographie nationale" subtitle="Focus operations" map-id="home-map" height="360px" />

            <x-alert-card
                :title="$alertTitle"
                :description="$alertDescription"
                :time="$alertTime"
                action-label="Voir la carte"
                action-url="{{ route('map.index') }}"
                image-url="{{ asset('images/public/field-response.png') }}"
                tone="orange"
            />

            <div class="grid gap-4 sm:grid-cols-3 xl:grid-cols-1">
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Zones a risque actives</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $riskZoneCount ?? 0 }}</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Hopitaux actifs</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $hospitalCount ?? 0 }}</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Ambulances disponibles</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $availableAmbulanceCount ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const element = document.getElementById('home-map');

        if (! element || typeof L === 'undefined') {
            return;
        }

        const markers = @json($mapMarkers ?? []);
        const map = L.map(element).setView([7.3697, 12.3547], 6);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const colors = {
            incident: '#ef4444',
            report: '#8b5cf6',
            sos: '#dc2626',
            'risk-zone': '#f97316',
            agency: '#2563eb',
            hospital: '#16a34a',
            ambulance: '#22c55e',
        };
        const bounds = [];
        const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        }[char]));

        markers.slice(0, 24).forEach((marker) => {
            if (! marker.latitude || ! marker.longitude) {
                return;
            }

            const point = [marker.latitude, marker.longitude];
            bounds.push(point);
            L.circleMarker(point, {
                radius: marker.type === 'risk-zone' ? 10 : 7,
                color: colors[marker.type] ?? '#0f172a',
                fillColor: colors[marker.type] ?? '#0f172a',
                fillOpacity: 0.78,
                weight: 2,
            })
                .addTo(map)
                .bindPopup(`<strong>${escapeHtml(marker.title)}</strong><br>${escapeHtml(marker.subtitle)}`);
        });

        if (bounds.length) {
            map.fitBounds(bounds, { padding: [24, 24], maxZoom: 12 });
        }
    });
</script>
@endpush
