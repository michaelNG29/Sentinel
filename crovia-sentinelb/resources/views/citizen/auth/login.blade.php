@extends('layouts.citizen')

@section('title', 'Connexion citoyen - Crovia Sentinel')

@section('content')
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="grid min-h-[620px] lg:grid-cols-[1.05fr_0.95fr]">
            <div class="relative hidden overflow-hidden bg-slate-950 lg:block">
                <img src="{{ asset('images/public/field-response.png') }}" alt="Equipe Crovia Sentinel sur le terrain" class="h-full w-full object-cover opacity-90">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/35 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-10 text-white">
                    <img src="{{ asset('images/brand/crovia-logo-light.svg') }}" alt="Crovia Sentinel" class="mb-8 h-14 w-auto">
                    <h1 class="max-w-xl text-4xl font-black tracking-normal">Connexion citoyen</h1>
                    <p class="mt-4 max-w-lg text-sm font-semibold leading-6 text-slate-200">
                        Connectez-vous pour declarer un incident, envoyer un SOS et conserver une trace claire de chaque operation.
                    </p>
                </div>
            </div>

            <div class="flex items-center px-6 py-10 sm:px-10 lg:px-14">
                <div class="w-full">
                    <div class="mb-8 lg:hidden">
                        <img src="{{ asset('images/brand/crovia-logo-dark.svg') }}" alt="Crovia Sentinel" class="h-12 w-auto">
                    </div>

                    <p class="text-xs font-black uppercase tracking-[0.24em] text-blue-700">Plateforme citoyenne</p>
                    <h2 class="mt-3 text-3xl font-black tracking-normal text-slate-950">Acceder a mon espace</h2>
                    <p class="mt-2 text-sm font-medium leading-6 text-slate-500">
                        Les operations sensibles sont reservees aux comptes identifies.
                    </p>

                    <form method="POST" action="{{ route('citizen.login') }}" class="mt-8 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="text-sm font-bold text-slate-700">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-950 outline-none transition focus:border-blue-500 focus:bg-white">
                        </div>

                        <div>
                            <label for="password" class="text-sm font-bold text-slate-700">Mot de passe</label>
                            <input id="password" name="password" type="password" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-950 outline-none transition focus:border-blue-500 focus:bg-white">
                        </div>

                        <label class="flex items-center gap-3 text-sm font-semibold text-slate-600">
                            <input name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                            Rester connecte
                        </label>

                        <button type="submit" class="w-full rounded-2xl bg-blue-700 px-5 py-3 text-sm font-black text-white shadow-lg shadow-blue-900/15 transition hover:bg-blue-800">
                            Se connecter
                        </button>
                    </form>

                    <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 text-sm font-semibold text-slate-600">
                        Pas encore inscrit ?
                        <a href="{{ route('register') }}" class="font-black text-blue-700 hover:text-blue-900">Creer un compte citoyen</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
