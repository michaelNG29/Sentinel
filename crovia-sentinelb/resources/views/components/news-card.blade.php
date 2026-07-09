@props([
    'title' => 'Nouvelle importante',
    'excerpt' => 'Résumé rapide de l’actualité pour informer rapidement les citoyens.',
    'date' => 'Aujourd’hui',
    'author' => 'Équipe Crovia Sentinel',
    'readTime' => '2 min',
    'imageUrl' => null,
    'badge' => 'Urgent',
    'url' => '#',
])

<article class="overflow-hidden rounded-[2rem] border border-slate-200/80 bg-white/95 shadow-[0_30px_90px_-35px_rgba(15,23,42,0.18)] transition hover:-translate-y-0.5 hover:shadow-[0_35px_110px_-40px_rgba(15,23,42,0.2)]">
    <div class="grid gap-6 lg:grid-cols-[0.95fr_0.65fr]">
        <div class="p-6 sm:p-7">
            <div class="flex items-center justify-between gap-3">
                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-emerald-700">
                    {{ $badge }}
                </span>
                <span class="text-xs text-slate-500">{{ $date }}</span>
            </div>

            <h2 class="mt-4 text-2xl font-semibold tracking-tight text-slate-900">{{ $title }}</h2>
            <p class="mt-4 text-sm leading-7 text-slate-600">{{ $excerpt }}</p>

            <div class="mt-6 flex flex-wrap items-center gap-3 text-sm text-slate-500">
                <p>{{ $author }}</p>
                <span class="h-1.5 w-1.5 rounded-full bg-slate-300"></span>
                <p>{{ $readTime }}</p>
            </div>

            <div class="mt-6">
                <a href="{{ $url }}" class="inline-flex items-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Lire la suite
                </a>
            </div>
        </div>

        <div class="relative overflow-hidden bg-slate-950">
            @if($imageUrl)
                <img src="{{ $imageUrl }}" alt="{{ $title }}" class="h-full w-full object-cover" />
            @else
                <div class="flex h-full min-h-[260px] items-center justify-center bg-slate-900 p-6 text-center text-sm text-slate-400">
                    Image d’actualité
                    manquante
                </div>
            @endif
            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/90 to-transparent p-6 text-slate-100">
                <p class="text-sm font-semibold">Actualité clé</p>
            </div>
        </div>
    </div>
</article>
