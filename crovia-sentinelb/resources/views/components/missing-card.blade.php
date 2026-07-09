@props([
    'name' => 'Nom complet',
    'age' => 'Âge inconnu',
    'gender' => 'Genre',
    'last_seen' => 'Dernière localisation inconnue',
    'missing_since' => 'Date inconnue',
    'description' => 'Description de la personne disparue',
    'photoUrl' => null,
    'contact' => 'Contactez-nous au +225 00 00 00 00',
    'status' => 'Disparu',
])

<article class="overflow-hidden rounded-[2rem] border border-slate-200/80 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 p-6 text-slate-100 shadow-[0_30px_90px_-35px_rgba(0,0,0,0.45)] sm:p-8">
    <div class="grid gap-6 lg:grid-cols-[0.95fr_0.8fr]">
        <div class="space-y-6">
            <div class="flex items-center justify-between gap-4 rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200 shadow-inner">
                <span class="rounded-full bg-emerald-500 px-3 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-white">{{ $status }}</span>
                <span class="text-xs text-slate-300">{{ $missing_since }}</span>
            </div>

            <div class="rounded-[1.5rem] bg-slate-950/60 p-6 shadow-xl shadow-slate-950/40">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div class="h-32 w-32 overflow-hidden rounded-[1.5rem] bg-slate-900 shadow-inner">
                        @if ($photoUrl)
                            <img src="{{ $photoUrl }}" alt="Photo de {{ $name }}" class="h-full w-full object-cover" />
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-slate-800 text-center text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">
                                Photo
                                manquante
                            </div>
                        @endif
                    </div>

                    <div class="space-y-2">
                        <h2 class="text-3xl font-semibold tracking-tight text-white">{{ $name }}</h2>
                        <p class="text-sm text-slate-400">{{ $gender }} • {{ $age }}</p>
                        <p class="text-sm text-slate-300">Dernière vue : <span class="font-semibold text-white">{{ $last_seen }}</span></p>
                    </div>
                </div>
            </div>

            <div class="rounded-[1.5rem] border border-white/10 bg-slate-950/50 p-6 text-sm leading-7 text-slate-300 shadow-inner">
                <h3 class="mb-3 text-base font-semibold text-white">Description</h3>
                <p>{{ $description }}</p>
            </div>
        </div>

        <aside class="space-y-6 rounded-[1.75rem] border border-white/10 bg-white/5 p-6 shadow-[0_20px_60px_-35px_rgba(255,255,255,0.12)]">
            <div class="space-y-3 rounded-3xl bg-slate-950/70 p-5">
                <p class="text-sm uppercase tracking-[0.25em] text-slate-400">Contact</p>
                <p class="text-lg font-semibold text-white">{{ $contact }}</p>
            </div>

            <div class="space-y-3 rounded-3xl bg-slate-950/70 p-5">
                <h4 class="text-sm uppercase tracking-[0.25em] text-slate-400">Ce qu’il faut faire</h4>
                <ul class="space-y-3 text-sm text-slate-300">
                    <li class="flex gap-2">
                        <span class="mt-1 inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        Signaler toute observation immédiatement.
                    </li>
                    <li class="flex gap-2">
                        <span class="mt-1 inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        Vérifier les environs proches et points de rassemblement.
                    </li>
                    <li class="flex gap-2">
                        <span class="mt-1 inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        Partager l’information avec les agences locales.
                    </li>
                </ul>
            </div>

            <div class="rounded-3xl border border-slate-700/60 bg-slate-950/60 p-5 text-sm text-slate-300">
                <p class="text-slate-400">Note</p>
                <p class="mt-2">Si vous voyez cette personne, ne l’approchez pas seul(e) ; contactez immédiatement les secours.</p>
            </div>
        </aside>
    </div>
</article>
