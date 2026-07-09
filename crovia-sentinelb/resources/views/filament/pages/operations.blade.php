@php
    use App\Filament\Resources\Dispatches\DispatchResource;
    use App\Filament\Resources\IncidentCategories\IncidentCategoryResource;
    use App\Filament\Resources\IncidentMedia\IncidentMediaResource;
    use App\Filament\Resources\Incidents\IncidentResource;
    use App\Filament\Resources\IncidentTypes\IncidentTypeResource;
    use App\Filament\Resources\IncidentUpdates\IncidentUpdateResource;
    use App\Filament\Resources\MedicalEmergencies\MedicalEmergencyResource;
    use App\Filament\Resources\MissingPeople\MissingPersonResource;
    use App\Filament\Resources\Reports\ReportResource;
    use App\Filament\Resources\SosAlerts\SosAlertResource;
    use App\Models\Dispatch;
    use App\Models\Incident;
    use App\Models\IncidentCategory;
    use App\Models\IncidentMedia;
    use App\Models\IncidentType;
    use App\Models\IncidentUpdate;
    use App\Models\MedicalEmergency;
    use App\Models\MissingPerson;
    use App\Models\Report;
    use App\Models\SosAlert;
    use Illuminate\Support\Facades\Schema;

    $count = fn (string $table, string $model): int => Schema::hasTable($table) ? $model::query()->count() : 0;
    $countWhereIn = function (string $table, string $model, string $column, array $values): int {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return 0;
        }

        return $model::query()->whereIn($column, $values)->count();
    };
    $countWhereNull = function (string $table, string $model, string $column): int {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return 0;
        }

        return $model::query()->whereNull($column)->count();
    };

    $incidentTotal = $count('incidents', Incident::class);
    $incidentPending = $countWhereIn('incidents', Incident::class, 'status', ['pending']);
    $incidentOpen = $countWhereIn('incidents', Incident::class, 'status', ['pending', 'verified', 'active']);
    $sosPending = $countWhereIn('sos_alerts', SosAlert::class, 'status', ['pending']);
    $sosOpen = $sosPending;
    $dispatchOpen = $countWhereIn('dispatches', Dispatch::class, 'status', ['assigned', 'accepted', 'in_progress']);
    $evidenceTotal = $count('incident_media', IncidentMedia::class);
    $updatesTotal = $count('incident_updates', IncidentUpdate::class);
    $reportTotal = $count('reports', Report::class);
    $incidentUnassigned = $countWhereNull('incidents', Incident::class, 'agency_id');
    $sosUnassigned = $countWhereNull('sos_alerts', SosAlert::class, 'agency_id');

    $summary = [
        ['label' => 'Incidents ouverts', 'value' => $incidentOpen, 'tone' => 'red', 'icon' => 'heroicon-o-exclamation-triangle'],
        ['label' => 'SOS en attente', 'value' => $sosOpen, 'tone' => 'orange', 'icon' => 'heroicon-o-bell-alert'],
        ['label' => 'Dispatch actifs', 'value' => $dispatchOpen, 'tone' => 'blue', 'icon' => 'heroicon-o-truck'],
        ['label' => 'Rapports citoyens', 'value' => $reportTotal, 'tone' => 'slate', 'icon' => 'heroicon-o-document-chart-bar'],
    ];

    $quickActions = [
        ['label' => 'Creer incident', 'url' => IncidentResource::getUrl('create'), 'icon' => 'heroicon-o-plus-circle', 'primary' => true],
        ['label' => 'Valider incidents', 'url' => IncidentResource::getUrl('index'), 'icon' => 'heroicon-o-check-circle'],
        ['label' => 'Voir SOS', 'url' => SosAlertResource::getUrl('index'), 'icon' => 'heroicon-o-bell-alert'],
        ['label' => 'Affecter equipe', 'url' => DispatchResource::getUrl('create'), 'icon' => 'heroicon-o-truck'],
        ['label' => 'Ajouter preuve', 'url' => IncidentMediaResource::getUrl('create'), 'icon' => 'heroicon-o-camera'],
    ];

    $validationQueue = [
        [
            'label' => 'Incidents a valider',
            'value' => $incidentPending,
            'meta' => $incidentUnassigned . ' sans autorite affectee',
            'url' => IncidentResource::getUrl('index'),
            'icon' => 'heroicon-o-exclamation-triangle',
            'tone' => 'red',
        ],
        [
            'label' => 'SOS a prendre en charge',
            'value' => $sosPending,
            'meta' => $sosUnassigned . ' sans autorite affectee',
            'url' => SosAlertResource::getUrl('index'),
            'icon' => 'heroicon-o-bell-alert',
            'tone' => 'orange',
        ],
        [
            'label' => 'Affectations terrain',
            'value' => $dispatchOpen,
            'meta' => 'Equipes en cours de mobilisation',
            'url' => DispatchResource::getUrl('index'),
            'icon' => 'heroicon-o-truck',
            'tone' => 'blue',
        ],
    ];

    $workflows = [
        [
            'title' => 'Reception et qualification',
            'description' => 'Entrees qui declenchent le traitement operationnel.',
            'items' => [
                ['label' => 'Incidents', 'count' => $incidentTotal, 'meta' => $incidentOpen . ' ouverts', 'icon' => 'heroicon-o-exclamation-triangle', 'url' => IncidentResource::getUrl('index'), 'create' => IncidentResource::getUrl('create'), 'tone' => 'red'],
                ['label' => 'Alertes SOS', 'count' => $count('sos_alerts', SosAlert::class), 'meta' => $sosOpen . ' en attente', 'icon' => 'heroicon-o-bell-alert', 'url' => SosAlertResource::getUrl('index'), 'create' => SosAlertResource::getUrl('create'), 'tone' => 'orange'],
                ['label' => 'Urgences medicales', 'count' => $count('medical_emergencies', MedicalEmergency::class), 'meta' => 'Cas sanitaires', 'icon' => 'heroicon-o-heart', 'url' => MedicalEmergencyResource::getUrl('index'), 'create' => MedicalEmergencyResource::getUrl('create'), 'tone' => 'rose'],
                ['label' => 'Rapports', 'count' => $reportTotal, 'meta' => 'Signalements citoyens', 'icon' => 'heroicon-o-document-chart-bar', 'url' => ReportResource::getUrl('index'), 'create' => ReportResource::getUrl('create'), 'tone' => 'slate'],
            ],
        ],
        [
            'title' => 'Traitement terrain',
            'description' => 'Affectations, preuves et journal de suivi des interventions.',
            'items' => [
                ['label' => 'Affectations', 'count' => $count('dispatches', Dispatch::class), 'meta' => $dispatchOpen . ' actives', 'icon' => 'heroicon-o-truck', 'url' => DispatchResource::getUrl('index'), 'create' => DispatchResource::getUrl('create'), 'tone' => 'blue'],
                ['label' => 'Evidences', 'count' => $evidenceTotal, 'meta' => 'Photos et videos', 'icon' => 'heroicon-o-photo', 'url' => IncidentMediaResource::getUrl('index'), 'create' => IncidentMediaResource::getUrl('create'), 'tone' => 'indigo'],
                ['label' => 'Mises a jour', 'count' => $updatesTotal, 'meta' => 'Journal operationnel', 'icon' => 'heroicon-o-clipboard-document-list', 'url' => IncidentUpdateResource::getUrl('index'), 'create' => IncidentUpdateResource::getUrl('create'), 'tone' => 'green'],
                ['label' => 'Personnes disparues', 'count' => $count('missing_people', MissingPerson::class), 'meta' => 'Dossiers de recherche', 'icon' => 'heroicon-o-magnifying-glass-circle', 'url' => MissingPersonResource::getUrl('index'), 'create' => MissingPersonResource::getUrl('create'), 'tone' => 'teal'],
            ],
        ],
        [
            'title' => 'Referentiels incident',
            'description' => 'Donnees de classification pour garder une saisie homogene.',
            'items' => [
                ['label' => 'Categories', 'count' => $count('incident_categories', IncidentCategory::class), 'meta' => 'Familles incident', 'icon' => 'heroicon-o-tag', 'url' => IncidentCategoryResource::getUrl('index'), 'create' => IncidentCategoryResource::getUrl('create'), 'tone' => 'purple'],
                ['label' => 'Types d incidents', 'count' => $count('incident_types', IncidentType::class), 'meta' => 'Nomenclature', 'icon' => 'heroicon-o-list-bullet', 'url' => IncidentTypeResource::getUrl('index'), 'create' => IncidentTypeResource::getUrl('create'), 'tone' => 'cyan'],
            ],
        ],
    ];

    $latestIncidents = Schema::hasTable('incidents')
        ? Incident::query()->latest()->take(5)->get()
        : collect();

    $toneClasses = [
        'red' => 'bg-red-50 text-red-700 ring-red-100',
        'orange' => 'bg-orange-50 text-orange-700 ring-orange-100',
        'blue' => 'bg-blue-50 text-blue-700 ring-blue-100',
        'slate' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'rose' => 'bg-rose-50 text-rose-700 ring-rose-100',
        'indigo' => 'bg-indigo-50 text-indigo-700 ring-indigo-100',
        'green' => 'bg-green-50 text-green-700 ring-green-100',
        'teal' => 'bg-teal-50 text-teal-700 ring-teal-100',
        'purple' => 'bg-purple-50 text-purple-700 ring-purple-100',
        'cyan' => 'bg-cyan-50 text-cyan-700 ring-cyan-100',
    ];
@endphp

<x-filament-panels::page>
    <style>
        .ops-page {
            color: #0f172a;
        }

        .ops-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 12px 30px rgba(15, 23, 42, .05);
        }

        .ops-hero {
            border-radius: 8px;
            background: #0f172a;
            color: #ffffff;
        }

        .ops-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 800;
        }

        .ops-link-primary {
            background: #2563eb;
            color: #ffffff;
        }

        .ops-link-secondary {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
        }

        .ops-module {
            display: grid;
            grid-template-columns: 48px minmax(0, 1fr) auto;
            gap: 14px;
            align-items: center;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px;
            background: #ffffff;
        }

        @media (max-width: 760px) {
            .ops-module {
                grid-template-columns: 48px minmax(0, 1fr);
            }

            .ops-module-actions {
                grid-column: 1 / -1;
                justify-content: flex-start;
            }
        }
    </style>

    <div class="ops-page space-y-5">
        <section class="ops-hero p-6">
            <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
                <div class="max-w-3xl">
                    <p class="text-xs font-black uppercase tracking-[0.28em] text-blue-200">Console unifiee</p>
                    <h1 class="mt-2 text-3xl font-black tracking-normal text-white">Centre operations</h1>
                    <p class="mt-2 max-w-2xl text-sm font-medium leading-6 text-slate-300">
                        Une entree unique pour qualifier, affecter, documenter et suivre les incidents sans chercher les ressources dans plusieurs menus.
                    </p>
                </div>

                <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4 xl:min-w-[560px]">
                    @foreach ($summary as $stat)
                        <div class="rounded-lg border border-white/10 bg-white/10 px-4 py-3">
                            <div class="flex items-center justify-between gap-3">
                                <x-filament::icon :icon="$stat['icon']" class="h-5 w-5 text-blue-200" />
                                <span class="text-2xl font-black text-white">{{ $stat['value'] }}</span>
                            </div>
                            <p class="mt-2 text-xs font-bold text-slate-300">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="ops-card p-4">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-base font-black text-slate-950">Actions immediates</h2>
                    <p class="text-sm font-medium text-slate-500">Les actions les plus utilisees restent visibles en permanence.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($quickActions as $action)
                        <a href="{{ $action['url'] }}" class="ops-link {{ $action['primary'] ?? false ? 'ops-link-primary' : 'ops-link-secondary' }}">
                            <x-filament::icon :icon="$action['icon']" class="mr-2 h-4 w-4" />
                            {{ $action['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">
            <div class="space-y-5">
                @foreach ($workflows as $workflow)
                    <section class="ops-card p-5">
                        <div class="mb-4 flex flex-col gap-1 md:flex-row md:items-end md:justify-between">
                            <div>
                                <h2 class="text-lg font-black text-slate-950">{{ $workflow['title'] }}</h2>
                                <p class="text-sm font-medium text-slate-500">{{ $workflow['description'] }}</p>
                            </div>
                        </div>

                        <div class="grid gap-3">
                            @foreach ($workflow['items'] as $item)
                                <article class="ops-module">
                                    <div class="grid h-12 w-12 place-items-center rounded-lg ring-1 {{ $toneClasses[$item['tone']] ?? $toneClasses['slate'] }}">
                                        <x-filament::icon :icon="$item['icon']" class="h-6 w-6" />
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="font-black text-slate-950">{{ $item['label'] }}</h3>
                                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-500">{{ $item['meta'] }}</span>
                                        </div>
                                        <p class="mt-1 text-sm font-medium text-slate-500">{{ $item['count'] }} element(s) dans la base</p>
                                    </div>
                                    <div class="ops-module-actions flex flex-wrap justify-end gap-2">
                                        <a href="{{ $item['url'] }}" class="ops-link ops-link-primary">Ouvrir</a>
                                        <a href="{{ $item['create'] }}" class="ops-link ops-link-secondary">Ajouter</a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <aside class="space-y-5">
                <section class="ops-card p-5">
                    <h2 class="text-base font-black text-slate-950">Validation agences</h2>
                    <p class="mt-1 text-sm font-medium text-slate-500">Les entrees critiques a qualifier ou cloturer par les equipes habilitees.</p>
                    <div class="mt-4 space-y-3">
                        @foreach ($validationQueue as $item)
                            <a href="{{ $item['url'] }}" class="flex items-center gap-3 rounded-lg border border-slate-200 bg-white p-3 transition hover:border-blue-200 hover:bg-blue-50">
                                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg ring-1 {{ $toneClasses[$item['tone']] ?? $toneClasses['slate'] }}">
                                    <x-filament::icon :icon="$item['icon']" class="h-5 w-5" />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-3">
                                        <p class="truncate text-sm font-black text-slate-950">{{ $item['label'] }}</p>
                                        <span class="text-lg font-black text-slate-950">{{ $item['value'] }}</span>
                                    </div>
                                    <p class="truncate text-xs font-semibold text-slate-500">{{ $item['meta'] }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>

                <section class="ops-card p-5">
                    <h2 class="text-base font-black text-slate-950">File prioritaire</h2>
                    <div class="mt-4 space-y-3">
                        @forelse ($latestIncidents as $incident)
                            <a href="{{ IncidentResource::getUrl('view', ['record' => $incident]) }}" class="block rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 transition hover:border-blue-200 hover:bg-blue-50">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-black text-slate-950">{{ $incident->title ?? 'Incident' }}</p>
                                        <p class="mt-1 text-xs font-semibold text-slate-500">{{ $incident->status ?? 'pending' }}</p>
                                    </div>
                                    <span class="rounded-full bg-white px-2 py-1 text-xs font-black text-slate-600">{{ $incident->severity ?? 'medium' }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-center text-sm font-medium text-slate-500">
                                Aucun incident prioritaire.
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="ops-card p-5">
                    <h2 class="text-base font-black text-slate-950">Qualite du suivi</h2>
                    <div class="mt-4 space-y-4">
                        @foreach ([
                            ['label' => 'Preuves collectees', 'value' => $evidenceTotal, 'color' => '#4f46e5'],
                            ['label' => 'Mises a jour', 'value' => $updatesTotal, 'color' => '#16a34a'],
                            ['label' => 'Incidents totaux', 'value' => $incidentTotal, 'color' => '#dc2626'],
                        ] as $metric)
                            <div>
                                <div class="mb-1 flex items-center justify-between text-sm font-bold text-slate-600">
                                    <span>{{ $metric['label'] }}</span>
                                    <span>{{ $metric['value'] }}</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full" style="width: {{ min(100, $metric['value'] * 10) }}%; background: {{ $metric['color'] }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </aside>
        </div>
    </div>
</x-filament-panels::page>
