<nav class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/80 backdrop-blur-xl">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/brand/crovia-mark.svg') }}" alt="Crovia Sentinel" class="h-11 w-11 rounded-2xl shadow-lg shadow-slate-900/10" />
            <div>
                <p class="text-base font-semibold tracking-tight text-slate-900">
                    {{ config('app.name', 'Crovia Sentinel') }}
                </p>
                <p class="text-xs text-slate-500">
                    Vigilance & sécurité
                </p>
            </div>
        </a>

        <div class="hidden items-center gap-6 md:flex">
            <a href="{{ route('home') }}" class="text-sm font-medium text-slate-600 transition hover:text-slate-900">
                Accueil
            </a>
            <a href="{{ route('report.create') }}" class="text-sm font-medium text-slate-600 transition hover:text-slate-900">
                Signaler
            </a>
            <a href="{{ route('public.incidents') }}" class="text-sm font-medium text-slate-600 transition hover:text-slate-900">
                Incidents
            </a>
            <a href="{{ route('public.alerts') }}" class="text-sm font-medium text-slate-600 transition hover:text-slate-900">
                SOS
            </a>
            <a href="{{ route('public.agencies') }}" class="text-sm font-medium text-slate-600 transition hover:text-slate-900">
                Agences
            </a>
            <a href="{{ route('map.index') }}" class="text-sm font-medium text-slate-600 transition hover:text-slate-900">
                Carte
            </a>
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Deconnexion
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Connexion
                </a>
            @endauth
            <a href="{{ url('/admin/login') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                Espace agent
            </a>
        </div>

        <div class="flex items-center gap-3 md:hidden">
            <a href="{{ route('map.index') }}" class="rounded-full border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700">
                Carte
            </a>
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full bg-slate-900 px-3 py-2 text-sm font-semibold text-white">
                        Sortir
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-full bg-slate-900 px-3 py-2 text-sm font-semibold text-white">
                    Connexion
                </a>
            @endauth
        </div>
    </div>

    <div class="border-t border-slate-200/80 px-4 py-3 md:hidden">
        <div class="flex gap-2 overflow-x-auto pb-1">
            <a href="{{ route('home') }}" class="shrink-0 rounded-full bg-slate-100 px-3 py-2 text-xs font-bold text-slate-700">
                Accueil
            </a>
            <a href="{{ route('report.create') }}" class="shrink-0 rounded-full bg-slate-100 px-3 py-2 text-xs font-bold text-slate-700">
                Signaler
            </a>
            <a href="{{ route('public.incidents') }}" class="shrink-0 rounded-full bg-slate-100 px-3 py-2 text-xs font-bold text-slate-700">
                Incidents
            </a>
            <a href="{{ route('public.alerts') }}" class="shrink-0 rounded-full bg-slate-100 px-3 py-2 text-xs font-bold text-slate-700">
                SOS
            </a>
            <a href="{{ route('public.agencies') }}" class="shrink-0 rounded-full bg-slate-100 px-3 py-2 text-xs font-bold text-slate-700">
                Agences
            </a>
            <a href="{{ url('/admin/login') }}" class="shrink-0 rounded-full bg-slate-900 px-3 py-2 text-xs font-bold text-white">
                Agent
            </a>
        </div>
    </div>
</nav>
