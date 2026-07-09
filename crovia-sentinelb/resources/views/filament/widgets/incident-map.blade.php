<x-filament-widgets::widget>
    <x-filament::section>
        <div class="mb-4 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-950 dark:text-white">Carte operationnelle en direct</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Incidents, signalements citoyens, SOS et moyens de reponse.</p>
            </div>
            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700 dark:bg-blue-400/10 dark:text-blue-200">
                Auto-refresh 15s
            </span>
        </div>

        <div id="incident-ops-map" style="height: 600px; width: 100%; border-radius: 8px;" wire:ignore></div>

        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const element = document.getElementById('incident-ops-map');

                if (! element || typeof L === 'undefined') {
                    return;
                }

                const endpoint = @json(route('map.markers'));
                const map = L.map(element).setView([7.3697, 12.3547], 6);
                const markerLayer = L.layerGroup().addTo(map);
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

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                const renderMarkers = (markers, fit = false) => {
                    const bounds = [];
                    markerLayer.clearLayers();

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
                            fillOpacity: 0.82,
                            weight: 2,
                        })
                            .addTo(markerLayer)
                            .bindPopup(`<strong>${escapeHtml(marker.title)}</strong><br>${escapeHtml(labels[marker.type] ?? marker.type)} - ${escapeHtml(marker.subtitle)}`);
                    });

                    if (fit && bounds.length) {
                        map.fitBounds(bounds, { padding: [32, 32], maxZoom: 13 });
                    }
                };

                const refreshMarkers = async (fit = false) => {
                    try {
                        const response = await fetch(endpoint, {
                            credentials: 'same-origin',
                            headers: {
                                Accept: 'application/json',
                            },
                        });

                        if (! response.ok) {
                            return;
                        }

                        const payload = await response.json();
                        renderMarkers(payload.markers || [], fit);
                    } catch (error) {
                        //
                    }
                };

                refreshMarkers(true);
                window.setInterval(() => refreshMarkers(false), 15000);
            });
        </script>
    </x-filament::section>
</x-filament-widgets::widget>
