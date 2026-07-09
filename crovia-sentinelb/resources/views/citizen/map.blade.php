@extends('layouts.citizen')

@section('title', 'Carte des incidents - Crovia Sentinel')

@section('content')
@php
    $legendItems = [
        ['color' => 'bg-rose-500', 'label' => 'Incident'],
        ['color' => 'bg-violet-500', 'label' => 'Signalement'],
        ['color' => 'bg-red-600', 'label' => 'SOS'],
        ['color' => 'bg-orange-500', 'label' => 'Zone a risque'],
        ['color' => 'bg-blue-600', 'label' => 'Agence'],
        ['color' => 'bg-emerald-500', 'label' => 'Secours'],
    ];
@endphp

<div class="space-y-8">
    <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-[0_24px_70px_-30px_rgba(15,23,42,0.25)] lg:grid lg:grid-cols-[0.95fr_1.05fr]">
        <div class="space-y-5 p-6 sm:p-8">
            <x-section-title
                eyebrow="Cartographie"
                title="Carte en temps reel des operations"
                description="Visualisez les incidents, zones a risque, agences, hopitaux et ambulances rattaches a la base de donnees."
            />

            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">Incidents</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $incidents->count() + $reports->count() }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">SOS</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $sosAlerts->count() }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">Moyens</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $agencies->count() + $hospitals->count() + $ambulances->count() }}</p>
                </div>
            </div>
        </div>
        <img
            src="{{ asset('images/public/field-response.png') }}"
            alt="Intervention de terrain"
            class="h-full min-h-80 w-full object-cover"
        />
    </section>

    <div class="rounded-3xl border border-slate-200/80 bg-white/90 p-4 shadow-[0_20px_60px_-25px_rgba(15,23,42,0.24)] backdrop-blur-xl sm:p-5">
        <x-search action="{{ route('map.index') }}" :value="$search" placeholder="Rechercher une zone, un incident ou une agence" button-label="Rechercher" />
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.25fr_0.75fr]">
        <x-map-card
            title="Carte operationnelle"
            subtitle="Analyse territoriale"
            map-id="citizen-map"
            height="620px"
            :legend-items="$legendItems"
        />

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
                    description="{{ \Illuminate\Support\Str::limit($incident->description ?? 'Aucune description disponible.', 120) }}"
                    category="{{ $category ?? 'Categorie' }}"
                    status="{{ $incident->status ?? 'pending' }}"
                    severity="{{ $incident->severity ?? 'medium' }}"
                    reported-at="{{ $reportedAt?->translatedFormat('d M Y') ?? 'A l instant' }}"
                    location="{{ $location?->address ?? 'Localisation a confirmer' }}"
                    assigned-agency="{{ $assignedAgency }}"
                />
            @empty
                <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50/70 p-8 text-center text-sm text-slate-500">
                    Aucun incident ne correspond a la recherche.
                </div>
            @endforelse

            @if($reports->isNotEmpty() || $sosAlerts->isNotEmpty() || $riskZones->isNotEmpty() || $agencies->isNotEmpty() || $hospitals->isNotEmpty() || $ambulances->isNotEmpty())
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Autres donnees sur la carte</h3>
                    <div class="mt-4 space-y-3 text-sm text-slate-600">
                        @foreach($reports->take(4) as $report)
                            <div class="flex items-center justify-between gap-4 rounded-2xl bg-violet-50 px-4 py-3 text-violet-800">
                                <span>{{ $report->title ?? 'Signalement citoyen' }}</span>
                                <span class="font-semibold">{{ $report->agency?->name ?? $report->status }}</span>
                            </div>
                        @endforeach
                        @foreach($sosAlerts->take(4) as $alert)
                            <div class="flex items-center justify-between gap-4 rounded-2xl bg-red-50 px-4 py-3 text-red-800">
                                <span>SOS {{ \Illuminate\Support\Str::headline((string) $alert->emergency_type) }}</span>
                                <span class="font-semibold">{{ $alert->agency?->name ?? $alert->status }}</span>
                            </div>
                        @endforeach
                        @foreach($riskZones->take(4) as $zone)
                            <div class="flex items-center justify-between gap-4 rounded-2xl bg-orange-50 px-4 py-3 text-orange-800">
                                <span>{{ $zone->name }}</span>
                                <span class="font-semibold">{{ $zone->level }}</span>
                            </div>
                        @endforeach
                        @foreach($agencies->take(4) as $agency)
                            <div class="flex items-center justify-between gap-4 rounded-2xl bg-blue-50 px-4 py-3 text-blue-800">
                                <span>{{ $agency->name }}</span>
                                <span class="font-semibold">{{ $agency->type }}</span>
                            </div>
                        @endforeach
                        @foreach($hospitals->take(3) as $hospital)
                            <div class="flex items-center justify-between gap-4 rounded-2xl bg-emerald-50 px-4 py-3 text-emerald-800">
                                <span>{{ $hospital->name }}</span>
                                <span class="font-semibold">{{ $hospital->available_beds ?? 0 }} lits</span>
                            </div>
                        @endforeach
                        @foreach($ambulances->take(3) as $ambulance)
                            <div class="flex items-center justify-between gap-4 rounded-2xl bg-emerald-50 px-4 py-3 text-emerald-800">
                                <span>{{ $ambulance->registration_number }}</span>
                                <span class="font-semibold">{{ $ambulance->status }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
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
        const element = document.getElementById('citizen-map');

        if (! element || typeof L === 'undefined') {
            return;
        }

        let markers = @json($mapMarkers ?? []);
        const markersEndpoint = new URL(@json(route('map.markers')), window.location.origin);
        const currentSearch = @json($search ?? '');

        if (currentSearch) {
            markersEndpoint.searchParams.set('q', currentSearch);
        }

        const map = L.map(element).setView([7.3697, 12.3547], 6);
        const markerLayer = L.layerGroup().addTo(map);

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
        const labels = {
            incident: 'Incident',
            report: 'Signalement',
            sos: 'SOS',
            'risk-zone': 'Zone a risque',
            agency: 'Agence',
            hospital: 'Hopital',
            ambulance: 'Ambulance',
        };
        const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        }[char]));

        const renderMarkers = (nextMarkers, fit = false) => {
            markerLayer.clearLayers();
            markers = nextMarkers || [];
            const bounds = [];

            markers.forEach((marker) => {
                if (! marker.latitude || ! marker.longitude) {
                    return;
                }

                const point = [marker.latitude, marker.longitude];
                const color = colors[marker.type] ?? '#0f172a';
                bounds.push(point);

                L.circleMarker(point, {
                    radius: ['risk-zone', 'sos'].includes(marker.type) ? 11 : 8,
                    color,
                    fillColor: color,
                    fillOpacity: 0.78,
                    weight: 2,
                })
                    .addTo(markerLayer)
                    .bindPopup(`<strong>${escapeHtml(marker.title)}</strong><br>${escapeHtml(labels[marker.type] ?? marker.type)} - ${escapeHtml(marker.subtitle)}`);
            });

            if (fit && bounds.length) {
                map.fitBounds(bounds, { padding: [32, 32], maxZoom: 13 });
            }
        };

        const refreshMarkers = async () => {
            try {
                const response = await fetch(markersEndpoint.toString(), {
                    headers: {
                        Accept: 'application/json',
                    },
                });

                if (! response.ok) {
                    return;
                }

                const payload = await response.json();
                renderMarkers(payload.markers || []);
            } catch (error) {
                //
            }
        };

        renderMarkers(markers, true);
        window.setInterval(refreshMarkers, 15000);
    });
</script>
@endpush
