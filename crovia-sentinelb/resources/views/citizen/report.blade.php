@extends('layouts.citizen')

@section('title', 'Signaler un incident - Crovia Sentinel')

@section('content')
<div class="grid gap-8 lg:grid-cols-[0.85fr_1.15fr]">
    <div class="space-y-6">
        <x-section-title
            eyebrow="Signalement citoyen"
            title="Deposez un incident en quelques clics"
            description="Vos informations alimentent les rapports citoyens afin que les agents puissent qualifier les faits et coordonner la suite."
        />

        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-[0_24px_70px_-30px_rgba(15,23,42,0.28)]">
            <img
                src="{{ asset('images/public/field-response.png') }}"
                alt="Equipe de reponse sur le terrain"
                class="h-64 w-full object-cover"
            />
            <div class="space-y-4 p-6">
                <div class="inline-flex items-center gap-2 rounded-full bg-orange-50 px-3 py-1 text-sm font-semibold text-orange-700">
                    <span class="h-2.5 w-2.5 rounded-full bg-orange-500"></span>
                    Verification par les agents
                </div>
                <p class="text-sm leading-7 text-slate-600">
                    Renseignez le lieu observe ou utilisez la position GPS. La localisation technique sera creee automatiquement pour les agents et la carte.
                </p>
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-[0_24px_70px_-30px_rgba(15,23,42,0.24)] backdrop-blur-xl sm:p-8">
        <form method="POST" action="{{ route('report.store') }}" class="space-y-6">
            @csrf

            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                    <label for="title" class="text-sm font-semibold text-slate-700">Titre</label>
                    <input id="title" name="title" type="text" value="{{ old('title') }}" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none ring-0 transition focus:border-orange-400 focus:bg-white" placeholder="Ex. Accident sur la nationale" />
                </div>

                <div class="space-y-2">
                    <label for="priority" class="text-sm font-semibold text-slate-700">Priorite</label>
                    <select id="priority" name="priority" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-orange-400 focus:bg-white">
                        @foreach(['low' => 'Faible', 'medium' => 'Moyenne', 'high' => 'Elevee', 'critical' => 'Critique'] as $value => $label)
                            <option value="{{ $value }}" {{ old('priority', 'medium') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                    <label for="category_id" class="text-sm font-semibold text-slate-700">Categorie</label>
                    <select id="category_id" name="category_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-orange-400 focus:bg-white">
                        <option value="">Autre categorie</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="incident_type_id" class="text-sm font-semibold text-slate-700">Type d'incident</label>
                    <select id="incident_type_id" name="incident_type_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-orange-400 focus:bg-white">
                        <option value="">Type non precise</option>
                        @foreach($incidentTypes as $type)
                            @php
                                $typeCategory = $type->relationLoaded('category') ? $type->category?->name : null;
                            @endphp
                            <option value="{{ $type->id }}" {{ (string) old('incident_type_id') === (string) $type->id ? 'selected' : '' }}>
                                {{ $type->name }}{{ $typeCategory ? ' - ' . $typeCategory : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label for="address" class="text-sm font-semibold text-slate-700">Lieu de l'incident</label>
                <input id="address" name="address" type="text" value="{{ old('address') }}" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-orange-400 focus:bg-white" placeholder="Ex. Ngousso, face pharmacie centrale" />
                <input id="latitude" name="latitude" type="hidden" value="{{ old('latitude') }}" />
                <input id="longitude" name="longitude" type="hidden" value="{{ old('longitude') }}" />
                <div class="flex flex-wrap items-center gap-3">
                    <button id="use-current-location" type="button" class="inline-flex items-center rounded-full border border-orange-200 bg-orange-50 px-4 py-2 text-sm font-semibold text-orange-700 transition hover:bg-orange-100">
                        Utiliser ma position GPS
                    </button>
                    <span id="location-status" class="text-sm text-slate-500">
                        La position GPS ameliore le routage vers l'autorite la plus proche.
                    </span>
                </div>
            </div>

            <div class="space-y-2">
                <label for="description" class="text-sm font-semibold text-slate-700">Description</label>
                <textarea id="description" name="description" rows="5" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-orange-400 focus:bg-white" placeholder="Decrivez les faits observes, les risques visibles et les personnes concernees.">{{ old('description') }}</textarea>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                <p class="max-w-xl text-sm text-slate-600">Le signalement est cree comme rapport citoyen, puis verifie par les agents avant d'etre transforme en incident operationnel.</p>
                <x-button type="submit" variant="primary">Envoyer le signalement</x-button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const button = document.getElementById('use-current-location');
        const latitude = document.getElementById('latitude');
        const longitude = document.getElementById('longitude');
        const status = document.getElementById('location-status');

        if (! button || ! latitude || ! longitude || ! status) {
            return;
        }

        button.addEventListener('click', function () {
            if (! navigator.geolocation) {
                status.textContent = 'La geolocalisation n est pas disponible sur ce navigateur.';
                return;
            }

            status.textContent = 'Recherche de votre position...';
            button.disabled = true;

            navigator.geolocation.getCurrentPosition(function (position) {
                latitude.value = position.coords.latitude.toFixed(7);
                longitude.value = position.coords.longitude.toFixed(7);
                status.textContent = 'Position GPS ajoutee au signalement.';
                button.disabled = false;
            }, function () {
                status.textContent = 'Position non recuperee. Verifiez l autorisation GPS ou precisez bien l adresse.';
                button.disabled = false;
            }, {
                enableHighAccuracy: true,
                timeout: 12000,
                maximumAge: 60000,
            });
        });
    });
</script>
@endpush
