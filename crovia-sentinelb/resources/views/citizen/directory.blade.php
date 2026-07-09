@extends('layouts.citizen')

@section('title', $title . ' - Crovia Sentinel')

@section('content')
<div class="space-y-8">
    <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-[0_24px_70px_-30px_rgba(15,23,42,0.25)] lg:grid lg:grid-cols-[1fr_0.82fr]">
        <div class="space-y-5 p-6 sm:p-8">
            <x-section-title
                eyebrow="Espace public"
                :title="$title"
                :description="$description"
            />

            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">Elements charges</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $total }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">Source</p>
                    <p class="mt-2 text-base font-semibold text-slate-900">Base metier</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">Mise a jour</p>
                    <p class="mt-2 text-base font-semibold text-slate-900">En direct</p>
                </div>
            </div>
        </div>
        <img src="{{ asset('images/public/field-response.png') }}" alt="{{ $title }}" class="h-full min-h-80 w-full object-cover" />
    </section>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('public.incidents') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-950">Incidents</a>
        <a href="{{ route('public.alerts') }}" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700 shadow-sm transition hover:bg-red-100">SOS</a>
        <a href="{{ route('public.agencies') }}" class="rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm font-semibold text-blue-700 shadow-sm transition hover:bg-blue-100">Agences</a>
        <a href="{{ route('public.risk-zones') }}" class="rounded-2xl border border-orange-200 bg-orange-50 px-4 py-3 text-sm font-semibold text-orange-700 shadow-sm transition hover:bg-orange-100">Zones a risque</a>
    </div>

    <section class="space-y-5">
        @forelse($items as $item)
            @switch($type)
                @case('incidents')
                    @php
                        $location = $item->relationLoaded('location') ? $item->location : null;
                        $category = $item->relationLoaded('category') ? $item->category?->name : null;
                    @endphp
                    <x-incident-card
                        title="{{ $item->title ?? 'Incident' }}"
                        description="{{ \Illuminate\Support\Str::limit($item->description ?? 'Aucune description disponible.', 150) }}"
                        category="{{ $category ?? 'Incident' }}"
                        status="{{ $item->status ?? 'pending' }}"
                        severity="{{ $item->severity ?? 'medium' }}"
                        reported-at="{{ $item->created_at?->translatedFormat('d M Y') ?? 'A l instant' }}"
                        location="{{ $location?->address ?? 'Localisation a confirmer' }}"
                        action-url="{{ route('map.index') }}"
                    />
                    @break

                @case('alerts')
                    <x-alert-card
                        title="SOS {{ \Illuminate\Support\Str::headline((string) ($item->emergency_type ?? 'urgence')) }}"
                        description="Alerte citoyenne transmise automatiquement a l'autorite concernee la plus proche."
                        time="{{ $item->created_at?->diffForHumans() ?? 'A l instant' }}"
                        action-label="Voir la carte"
                        action-url="{{ route('map.index') }}"
                        image-url="{{ asset('images/public/field-response.png') }}"
                        tone="rose"
                    />
                    @break

                @case('agencies')
                    @php
                        $location = $item->relationLoaded('location') ? $item->location : null;
                    @endphp
                    <x-agency-card
                        name="{{ $item->name ?? 'Agence' }}"
                        description="Autorite operationnelle referencee dans Crovia Sentinel."
                        type="{{ \Illuminate\Support\Str::headline((string) ($item->type ?? 'Agence')) }}"
                        coverage="{{ $location?->address ?? $location?->city ?? 'Zone a definir' }}"
                        contact="{{ $item->phone ?? 'Non renseigne' }}"
                    />
                    @break

                @case('hospitals')
                    @php
                        $location = $item->relationLoaded('location') ? $item->location : null;
                    @endphp
                    <x-hospital-card
                        name="{{ $item->name ?? 'Centre hospitalier' }}"
                        address="{{ $location?->address ?? 'Adresse a renseigner' }}"
                        status="{{ $item->status ?? 'Reference' }}"
                        capacity="{{ ($item->available_beds ?? 0) . ' lits disponibles' }}"
                        :services="array_filter([$item->type ?? null, ($item->emergency_service ?? false) ? 'Urgences' : null])"
                        contact="{{ $item->phone ?? null }}"
                    />
                    @break

                @case('ambulances')
                    <x-ambulance-card
                        vehicle="{{ $item->registration_number ?? 'Ambulance' }}"
                        status="{{ $item->status ?? 'Referencee' }}"
                        location="{{ $item->relationLoaded('agency') ? ($item->agency?->name ?? 'Agence a confirmer') : 'Position a confirmer' }}"
                        eta="Selon disponibilite"
                        driver="{{ $item->model ?? 'Equipe a confirmer' }}"
                    />
                    @break

                @case('risk-zones')
                    @php
                        $location = $item->relationLoaded('location') ? $item->location : null;
                    @endphp
                    <x-news-card
                        title="{{ $item->name ?? 'Zone a risque' }}"
                        excerpt="{{ \Illuminate\Support\Str::limit($item->description ?? 'Zone surveillee par Crovia Sentinel.', 160) }}"
                        date="{{ $item->created_at?->translatedFormat('d M Y') ?? 'A l instant' }}"
                        badge="{{ \Illuminate\Support\Str::headline((string) ($item->level ?? $item->risk_type ?? 'Risque')) }}"
                        image-url="{{ asset('images/public/hero-command-center.png') }}"
                        url="{{ route('map.index', ['q' => $location?->address]) }}"
                    />
                    @break

                @case('missing')
                    <x-missing-card
                        name="{{ $item->full_name ?? 'Personne disparue' }}"
                        age="{{ $item->age ?? 'Age inconnu' }}"
                        gender="{{ $item->gender ?? 'Genre non renseigne' }}"
                        last_seen="{{ $item->last_seen_location ?? 'Derniere localisation inconnue' }}"
                        missing_since="{{ $item->missing_since ?? 'Date inconnue' }}"
                        description="{{ $item->description ?? 'Aucune description disponible.' }}"
                        status="{{ $item->status ?? 'Recherche' }}"
                    />
                    @break
            @endswitch
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50/80 p-10 text-center">
                <h2 class="text-xl font-semibold text-slate-900">Aucune donnee disponible</h2>
                <p class="mt-2 text-sm text-slate-500">Cette section est bien chargee, mais la base ne contient pas encore d'element publiable.</p>
            </div>
        @endforelse
    </section>
</div>
@endsection
