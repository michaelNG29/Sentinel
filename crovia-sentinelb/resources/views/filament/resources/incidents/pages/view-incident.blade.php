@php
    $incident = $this->record->loadMissing([
        'category',
        'type',
        'location.region',
        'location.city',
        'reporter',
        'media',
        'updates.user',
        'dispatches.agency',
        'dispatches.responder.user',
    ]);

    $statusLabels = [
        'pending' => 'En attente',
        'verified' => 'Verifie',
        'active' => 'Actif',
        'rejected' => 'Rejete',
        'resolved' => 'Resolue',
    ];

    $severityLabels = [
        'low' => 'Faible',
        'medium' => 'Moyenne',
        'high' => 'Elevee',
        'critical' => 'Critique',
    ];

    $media = $incident->media;
    $updates = $incident->updates->sortByDesc('created_at')->values();
    $dispatches = $incident->dispatches;
    $locationName = collect([
        $incident->location?->city?->name,
        $incident->location?->region?->name,
    ])->filter()->join(', ') ?: ($incident->location?->address ?: 'Localisation non definie');

    $assignedTo = $dispatches->first()?->agency?->name ?: 'Non assigne';
    $reference = 'INC-' . ($incident->reported_at?->format('Y') ?: now()->format('Y')) . '-' . str_pad((string) $incident->id, 6, '0', STR_PAD_LEFT);
    $status = $statusLabels[$incident->status] ?? ucfirst((string) $incident->status);
    $severity = $severityLabels[$incident->severity] ?? ucfirst((string) $incident->severity);

    $statCards = [
        ['label' => 'Victimes', 'value' => 0, 'tone' => 'red', 'icon' => 'users', 'bg' => '#fef2f2', 'color' => '#dc2626'],
        ['label' => 'Evidences', 'value' => $media->count(), 'tone' => 'blue', 'icon' => 'camera', 'bg' => '#eff6ff', 'color' => '#2563eb'],
        ['label' => 'Alertes', 'value' => 0, 'tone' => 'red', 'icon' => 'bell', 'bg' => '#fef2f2', 'color' => '#dc2626'],
        ['label' => 'Interventions', 'value' => $dispatches->count(), 'tone' => 'green', 'icon' => 'truck', 'bg' => '#f0fdf4', 'color' => '#16a34a'],
    ];

    $tabs = [
        ['label' => 'Apercu', 'count' => null, 'active' => true],
        ['label' => 'Victimes', 'count' => 0],
        ['label' => 'Evidences', 'count' => $media->count()],
        ['label' => 'Alertes', 'count' => 0],
        ['label' => 'Commentaires', 'count' => 0],
        ['label' => 'Mises a jour', 'count' => $updates->count()],
        ['label' => 'Affectations', 'count' => $dispatches->count()],
        ['label' => 'Notifications', 'count' => 0],
    ];
@endphp

<x-filament-panels::page>
    <style>
        .incident-board {
            color: #0f172a;
        }

        .incident-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }

        .incident-map {
            position: relative;
            min-height: 260px;
            overflow: hidden;
            border-radius: 8px;
            background:
                radial-gradient(circle at 52% 48%, rgba(239, 68, 68, .22) 0 10%, transparent 11%),
                radial-gradient(circle at 52% 48%, rgba(239, 68, 68, .14) 0 20%, transparent 21%),
                linear-gradient(24deg, transparent 0 36%, rgba(245, 158, 11, .45) 37% 39%, transparent 40%),
                linear-gradient(116deg, transparent 0 44%, rgba(59, 130, 246, .28) 45% 47%, transparent 48%),
                linear-gradient(155deg, transparent 0 50%, rgba(245, 158, 11, .42) 51% 53%, transparent 54%),
                #d9ecd4;
        }

        .incident-map::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(90deg, rgba(34, 197, 94, .14) 1px, transparent 1px),
                linear-gradient(rgba(34, 197, 94, .12) 1px, transparent 1px);
            background-size: 58px 58px;
        }

        .incident-pin {
            position: absolute;
            left: 50%;
            top: 45%;
            width: 46px;
            height: 46px;
            transform: translate(-50%, -50%);
            border-radius: 999px;
            background: #ef233c;
            color: white;
            display: grid;
            place-items: center;
            box-shadow: 0 0 0 20px rgba(239, 35, 60, .18), 0 0 0 42px rgba(239, 35, 60, .12);
            z-index: 2;
        }

        .incident-pill {
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 800;
        }

        .incident-photo {
            min-height: 94px;
            background:
                linear-gradient(135deg, rgba(15, 23, 42, .2), rgba(15, 23, 42, .56)),
                linear-gradient(45deg, #cbd5e1, #64748b);
            border-radius: 6px;
            overflow: hidden;
        }
    </style>

    <div class="incident-board space-y-4">
        <section class="incident-card p-4">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
                <div class="flex gap-4">
                    <div class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-red-50 text-red-600 ring-1 ring-red-100">
                        <x-filament::icon icon="heroicon-o-shield-exclamation" class="h-8 w-8" />
                    </div>
                    <div>
                        <div class="mb-2 flex flex-wrap items-center gap-2 text-sm text-slate-500">
                            <span>Incidents</span>
                            <span>/</span>
                            <span>Detail</span>
                            <span>/</span>
                            <span>{{ $reference }}</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="text-2xl font-black tracking-normal text-slate-950 md:text-3xl">{{ $reference }}</h1>
                            <span class="incident-pill bg-red-600 text-white">{{ strtoupper($status) }}</span>
                        </div>
                        <p class="mt-1 text-base font-medium text-slate-600">
                            {{ $incident->title }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ \App\Filament\Resources\Incidents\IncidentResource::getUrl('edit', ['record' => $incident]) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-800 shadow-sm hover:bg-slate-50">
                        <x-filament::icon icon="heroicon-o-pencil-square" class="h-4 w-4" />
                        Modifier
                    </a>
                    <button type="button" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-800 shadow-sm">
                        <x-filament::icon icon="heroicon-o-check-circle" class="h-4 w-4" />
                        Cloturer
                    </button>
                    <button type="button" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-bold text-white shadow-sm">
                        <x-filament::icon icon="heroicon-o-bolt" class="h-4 w-4" />
                        Actions
                    </button>
                </div>
            </div>

            <div class="mt-5 grid gap-4 border-t border-slate-200 pt-4 md:grid-cols-2 xl:grid-cols-5">
                <div class="flex items-center gap-3">
                    <x-filament::icon icon="heroicon-o-calendar-days" class="h-7 w-7 text-slate-700" />
                    <div>
                        <div class="text-xs font-medium text-slate-500">Cree le</div>
                        <div class="text-sm font-extrabold text-slate-950">{{ $incident->reported_at?->format('d/m/Y, H:i') ?: '-' }}</div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <x-filament::icon icon="heroicon-o-map-pin" class="h-8 w-8 text-blue-600" />
                    <div>
                        <div class="text-xs font-medium text-slate-500">Localisation</div>
                        <div class="text-sm font-extrabold text-slate-950">{{ $locationName }}</div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <x-filament::icon icon="heroicon-o-flag" class="h-8 w-8 text-red-600" />
                    <div>
                        <div class="text-xs font-medium text-slate-500">Priorite</div>
                        <div class="text-sm font-extrabold text-red-600">{{ $severity }}</div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <x-filament::icon icon="heroicon-o-clock" class="h-8 w-8 text-slate-700" />
                    <div>
                        <div class="text-xs font-medium text-slate-500">Statut</div>
                        <div class="text-sm font-extrabold text-slate-950">{{ $status }}</div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="grid h-9 w-9 place-items-center rounded-full bg-slate-100 text-slate-700">
                        <x-filament::icon icon="heroicon-o-user-circle" class="h-7 w-7" />
                    </div>
                    <div>
                        <div class="text-xs font-medium text-slate-500">Assigne a</div>
                        <div class="text-sm font-extrabold text-slate-950">{{ $assignedTo }}</div>
                    </div>
                </div>
            </div>
        </section>

        <nav class="incident-card flex gap-1 overflow-x-auto px-4 pt-2">
            @foreach ($tabs as $tab)
                <div class="flex min-w-max items-center gap-2 border-b-2 px-4 py-3 text-sm font-bold {{ $tab['active'] ?? false ? 'border-orange-500 text-orange-600' : 'border-transparent text-slate-700' }}">
                    <span>{{ $tab['label'] }}</span>
                    @if ($tab['count'] !== null)
                        <span class="grid h-5 min-w-5 place-items-center rounded-full px-1.5 text-xs text-white {{ ($tab['count'] ?? 0) > 0 ? 'bg-blue-600' : 'bg-slate-400' }}">{{ $tab['count'] }}</span>
                    @endif
                </div>
            @endforeach
        </nav>

        <div class="grid gap-4 xl:grid-cols-[1.05fr_2fr]">
            <section class="incident-card p-3">
                <div class="mb-2 inline-flex rounded-md bg-white px-3 py-2 text-sm font-extrabold shadow-sm">Localisation sur carte</div>
                <div class="incident-map">
                    <div class="incident-pin">
                        <x-filament::icon icon="heroicon-s-map-pin" class="h-7 w-7" />
                    </div>
                    <div class="absolute bottom-16 left-1/2 z-10 -translate-x-1/2 text-lg font-black text-slate-800">{{ $incident->location?->city?->name ?: 'Incident' }}</div>
                    <div class="absolute left-3 top-14 z-10 grid overflow-hidden rounded-md bg-white shadow">
                        <button class="h-10 w-10 text-xl font-black">+</button>
                        <button class="h-10 w-10 border-t border-slate-200 text-xl font-black">-</button>
                    </div>
                    <div class="absolute bottom-3 left-3 z-10 rounded-md bg-white px-3 py-2 text-sm font-bold shadow">Satellite</div>
                </div>
            </section>

            <div class="grid gap-4">
                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($statCards as $card)
                        <div class="incident-card p-4">
                            <div class="flex items-center gap-3">
                                <div class="grid h-12 w-12 place-items-center rounded-xl" style="background: {{ $card['bg'] }}; color: {{ $card['color'] }}">
                                    <x-filament::icon :icon="'heroicon-o-' . $card['icon']" class="h-7 w-7" />
                                </div>
                                <div>
                                    <div class="text-sm font-extrabold text-slate-900">{{ $card['label'] }}</div>
                                    <div class="text-3xl font-black text-slate-950">{{ $card['value'] }}</div>
                                </div>
                            </div>
                            <div class="mt-3 h-1 rounded-full" style="background: {{ $card['color'] }}"></div>
                        </div>
                    @endforeach
                </div>

                <div class="grid gap-4 xl:grid-cols-[1fr_1.45fr]">
                    <section class="incident-card p-4">
                        <h2 class="text-base font-black text-slate-950">Informations principales</h2>
                        <dl class="mt-3 grid grid-cols-[140px_1fr] gap-x-4 gap-y-2 text-sm">
                            <dt class="font-bold text-slate-600">Type d'incident</dt>
                            <dd class="font-semibold text-slate-950">{{ $incident->type?->name ?: '-' }}</dd>
                            <dt class="font-bold text-slate-600">Categorie</dt>
                            <dd class="font-semibold text-slate-950">{{ $incident->category?->name ?: '-' }}</dd>
                            <dt class="font-bold text-slate-600">Debut</dt>
                            <dd class="font-semibold text-slate-950">{{ $incident->reported_at?->format('d/m/Y H:i') ?: '-' }}</dd>
                            <dt class="font-bold text-slate-600">Derniere mise a jour</dt>
                            <dd class="font-semibold text-slate-950">{{ $updates->first()?->created_at?->format('d/m/Y H:i') ?: $incident->updated_at?->format('d/m/Y H:i') }}</dd>
                            <dt class="font-bold text-slate-600">Description</dt>
                            <dd class="font-bold leading-tight text-slate-950">{{ $incident->description }}</dd>
                        </dl>
                    </section>

                    <section class="incident-card p-4">
                        <div class="mb-3 flex items-center justify-between">
                            <h2 class="text-base font-black text-slate-950">Photos principales</h2>
                            <x-filament::icon icon="heroicon-o-arrows-pointing-out" class="h-5 w-5 text-slate-500" />
                        </div>
                        <div class="grid grid-cols-2 gap-2 md:grid-cols-4">
                            @forelse ($media->take(4) as $item)
                                <div class="incident-photo">
                                    @if ($item->file_type === 'image')
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($item->file_path) }}" alt="Evidence" class="h-full w-full object-cover">
                                    @else
                                        <div class="grid h-full place-items-center text-white">
                                            <x-filament::icon icon="heroicon-o-play-circle" class="h-10 w-10" />
                                        </div>
                                    @endif
                                </div>
                            @empty
                                @for ($i = 0; $i < 4; $i++)
                                    <div class="incident-photo grid place-items-center text-white">
                                        <x-filament::icon icon="heroicon-o-photo" class="h-8 w-8" />
                                    </div>
                                @endfor
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>
        </div>

        <div class="grid gap-4 xl:grid-cols-4">
            <section class="incident-card p-4">
                <h3 class="mb-3 flex items-center gap-2 text-base font-black"><x-filament::icon icon="heroicon-o-users" class="h-5 w-5 text-red-600" /> Victimes (0)</h3>
                <div class="rounded-md border border-dashed border-slate-200 p-6 text-center text-sm font-semibold text-slate-500">Aucune victime liee a ce modele.</div>
                <div class="mt-3 text-center text-sm font-bold text-blue-600">Voir toutes les victimes -></div>
            </section>

            <section class="incident-card p-4">
                <h3 class="mb-3 flex items-center gap-2 text-base font-black"><x-filament::icon icon="heroicon-o-camera" class="h-5 w-5 text-blue-600" /> Evidences ({{ $media->count() }})</h3>
                <div class="grid grid-cols-3 gap-2">
                    @forelse ($media->take(6) as $item)
                        <div class="incident-photo min-h-16 grid place-items-center text-white">
                            <x-filament::icon :icon="$item->file_type === 'image' ? 'heroicon-o-photo' : 'heroicon-o-play-circle'" class="h-7 w-7" />
                        </div>
                    @empty
                        <div class="col-span-3 rounded-md border border-dashed border-slate-200 p-6 text-center text-sm font-semibold text-slate-500">Aucune evidence.</div>
                    @endforelse
                </div>
                <div class="mt-3 text-center text-sm font-bold text-blue-600">Voir toutes les evidences -></div>
            </section>

            <section class="incident-card p-4">
                <h3 class="mb-3 flex items-center gap-2 text-base font-black"><x-filament::icon icon="heroicon-o-bell-alert" class="h-5 w-5 text-red-600" /> Alertes associees (0)</h3>
                <div class="rounded-md border border-dashed border-slate-200 p-6 text-center text-sm font-semibold text-slate-500">Aucune alerte liee a ce modele.</div>
                <div class="mt-3 text-center text-sm font-bold text-blue-600">Voir toutes les alertes -></div>
            </section>

            <section class="incident-card p-4">
                <h3 class="mb-3 flex items-center gap-2 text-base font-black"><x-filament::icon icon="heroicon-o-user-group" class="h-5 w-5 text-purple-600" /> Affectations ({{ $dispatches->count() }})</h3>
                <div class="space-y-2">
                    @forelse ($dispatches->take(3) as $dispatch)
                        <div class="grid grid-cols-[1fr_auto] items-center gap-2 text-sm">
                            <div>
                                <div class="font-bold text-slate-950">{{ $dispatch->agency?->name ?: 'Organisation' }}</div>
                                <div class="text-xs text-slate-500">{{ $dispatch->responder?->badge_number ?: 'Equipe non definie' }}</div>
                            </div>
                            <span class="incident-pill bg-blue-50 text-blue-700">{{ str_replace('_', ' ', $dispatch->status) }}</span>
                        </div>
                    @empty
                        <div class="rounded-md border border-dashed border-slate-200 p-6 text-center text-sm font-semibold text-slate-500">Aucune affectation.</div>
                    @endforelse
                </div>
                <div class="mt-3 text-center text-sm font-bold text-blue-600">Voir toutes les affectations -></div>
            </section>
        </div>

        <div class="grid gap-4 xl:grid-cols-4">
            <section class="incident-card p-4">
                <h3 class="mb-3 flex items-center gap-2 text-base font-black"><x-filament::icon icon="heroicon-o-chat-bubble-left-right" class="h-5 w-5 text-slate-700" /> Commentaires (0)</h3>
                <div class="rounded-md border border-dashed border-slate-200 p-6 text-center text-sm font-semibold text-slate-500">Aucun commentaire lie a ce modele.</div>
                <div class="mt-3 text-center text-sm font-bold text-blue-600">Voir tous les commentaires -></div>
            </section>

            <section class="incident-card p-4">
                <h3 class="mb-3 flex items-center gap-2 text-base font-black"><x-filament::icon icon="heroicon-o-arrow-path" class="h-5 w-5 text-slate-700" /> Mises a jour ({{ $updates->count() }})</h3>
                <div class="space-y-3">
                    @forelse ($updates->take(4) as $update)
                        <div class="grid grid-cols-[44px_1fr] gap-2 text-sm">
                            <div class="font-bold text-slate-700">{{ $update->created_at?->format('H:i') }}</div>
                            <div>
                                <div class="font-bold text-slate-950">{{ $update->message }}</div>
                                <div class="text-xs text-slate-500">{{ $update->user?->email ?: 'Utilisateur' }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-md border border-dashed border-slate-200 p-6 text-center text-sm font-semibold text-slate-500">Aucune mise a jour.</div>
                    @endforelse
                </div>
                <div class="mt-3 text-center text-sm font-bold text-blue-600">Voir toutes les mises a jour -></div>
            </section>

            <section class="incident-card p-4">
                <h3 class="mb-3 flex items-center gap-2 text-base font-black"><x-filament::icon icon="heroicon-o-bell" class="h-5 w-5 text-amber-500" /> Notifications (0)</h3>
                <div class="rounded-md border border-dashed border-slate-200 p-6 text-center text-sm font-semibold text-slate-500">Aucune notification liee a ce modele.</div>
                <div class="mt-3 text-center text-sm font-bold text-blue-600">Voir toutes les notifications -></div>
            </section>

            <section class="incident-card p-4">
                <h3 class="mb-3 flex items-center gap-2 text-base font-black"><x-filament::icon icon="heroicon-o-document-text" class="h-5 w-5 text-slate-700" /> Rapports associes</h3>
                <div class="rounded-md border border-dashed border-slate-200 p-6 text-center text-sm font-semibold text-slate-500">Aucun rapport directement lie a l'incident.</div>
                <div class="mt-3 text-center text-sm font-bold text-blue-600">Voir tous les rapports -></div>
            </section>
        </div>

        <section class="incident-card p-4">
            <h2 class="mb-4 text-base font-black text-slate-950">Gestion detaillee</h2>
            {{ $this->getRelationManagersContentComponent() }}
        </section>
    </div>
</x-filament-panels::page>
