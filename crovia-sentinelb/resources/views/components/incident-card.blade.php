@props([
    'title' => 'Incident',
    'description' => 'Description de l incident',
    'category' => 'Categorie',
    'status' => 'pending',
    'severity' => 'medium',
    'reportedAt' => null,
    'location' => 'Localisation inconnue',
    'assignedAgency' => null,
    'actionUrl' => null,
])

@php
    $statusLabels = [
        'pending' => 'En attente',
        'verified' => 'Verifie',
        'active' => 'Actif',
        'rejected' => 'Rejete',
        'resolved' => 'Resolu',
    ];

    $severityLabels = [
        'low' => 'Faible',
        'medium' => 'Moyenne',
        'high' => 'Elevee',
        'critical' => 'Critique',
    ];

    $statusTone = [
        'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
        'verified' => 'bg-blue-50 text-blue-700 border-blue-200',
        'active' => 'bg-orange-50 text-orange-700 border-orange-200',
        'rejected' => 'bg-slate-100 text-slate-600 border-slate-200',
        'resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    ][$status] ?? 'bg-slate-100 text-slate-700 border-slate-200';

    $severityTone = [
        'low' => 'bg-emerald-50 text-emerald-700',
        'medium' => 'bg-amber-50 text-amber-700',
        'high' => 'bg-orange-50 text-orange-700',
        'critical' => 'bg-rose-50 text-rose-700',
    ][$severity] ?? 'bg-slate-100 text-slate-700';
@endphp

<article class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-[0_24px_70px_-30px_rgba(15,23,42,0.18)] transition hover:-translate-y-0.5 hover:shadow-[0_28px_90px_-36px_rgba(15,23,42,0.22)]">
    <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
        <div class="space-y-4">
            <div class="inline-flex items-center gap-3 rounded-full bg-orange-50 px-3 py-2 text-sm font-semibold text-orange-700">
                <span class="h-2.5 w-2.5 rounded-full bg-orange-500"></span>
                {{ $category }}
            </div>

            <div class="space-y-2">
                <h3 class="text-2xl font-semibold text-slate-900">{{ $title }}</h3>
                <p class="max-w-2xl text-sm leading-7 text-slate-600">{{ $description }}</p>
            </div>
        </div>

        <div class="grid gap-3 text-sm sm:grid-cols-3">
            <div class="rounded-2xl border {{ $statusTone }} p-4">
                <p class="text-xs uppercase tracking-[0.2em] opacity-75">Statut</p>
                <p class="mt-2 font-semibold">{{ $statusLabels[$status] ?? $status }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 {{ $severityTone }} p-4">
                <p class="text-xs uppercase tracking-[0.2em] opacity-75">Gravite</p>
                <p class="mt-2 font-semibold">{{ $severityLabels[$severity] ?? $severity }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-slate-700">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Signale</p>
                <p class="mt-2 font-semibold text-slate-900">{{ $reportedAt ?? 'Non precise' }}</p>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Lieu</p>
            <p class="mt-3 text-sm leading-7 text-slate-700">{{ $location }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Equipe assignee</p>
            <p class="mt-3 text-sm leading-7 text-slate-700">{{ $assignedAgency ?? 'Aucune equipe assignee' }}</p>
        </div>
    </div>

    @if($actionUrl)
        <div class="mt-6 flex flex-wrap items-center gap-3">
            <a href="{{ $actionUrl }}" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                Voir sur la carte
            </a>
        </div>
    @endif
</article>
