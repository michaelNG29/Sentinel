<footer class="border-t border-slate-200 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 text-slate-200">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[1.2fr_0.7fr_0.7fr]">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/10 px-3 py-1 text-sm font-medium text-slate-100 shadow-sm backdrop-blur">
                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                    Système de vigilance intelligent
                </div>
                <h3 class="mt-5 text-2xl font-semibold tracking-tight text-white">
                    {{ config('app.name', 'Crovia Sentinel') }}
                </h3>
                <p class="mt-4 max-w-xl text-sm leading-7 text-slate-300">
                    Une expérience premium dédiée à la détection rapide, à la coordination efficace et à la protection proactive des communautés.
                </p>
            </div>

            <div>
                <h4 class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">
                    Navigation
                </h4>
                <ul class="mt-4 space-y-3 text-sm text-slate-300">
                    <li>
                        <a href="{{ route('home') }}" class="transition hover:text-white">
                            Accueil
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('report.create') }}" class="transition hover:text-white">
                            Signaler un incident
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('map.index') }}" class="transition hover:text-white">
                            Carte des incidents
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">
                    Contact
                </h4>
                <ul class="mt-4 space-y-3 text-sm text-slate-300">
                    <li>
                        <a href="mailto:support@crovia-sentinel.com" class="transition hover:text-white">
                            support@crovia-sentinel.com
                        </a>
                    </li>
                    <li>
                        <a href="tel:+237655766497" class="transition hover:text-white">
                            +237 655 76 64 97
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="transition hover:text-white">
                            Espace agent
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-3 border-t border-white/10 pt-6 text-sm text-slate-400 sm:flex-row sm:items-center sm:justify-between">
            <p>
                &copy; {{ date('Y') }} {{ config('app.name', 'Crovia Sentinel') }}. Tous droits réservés.
            </p>
            <p class="font-medium text-slate-300">
                Conçu pour une réponse rapide, fiable et transparente.
            </p>
        </div>
    </div>
</footer>
