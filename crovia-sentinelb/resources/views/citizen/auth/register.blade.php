@extends('layouts.citizen')

@section('title', 'Inscription citoyen - Crovia Sentinel')

@section('content')
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="grid min-h-[680px] lg:grid-cols-[0.95fr_1.05fr]">
            <div class="relative hidden overflow-hidden bg-slate-950 lg:block">
                <img src="{{ asset('images/public/hero-command-center.png') }}" alt="Centre de commandement Crovia Sentinel" class="h-full w-full object-cover opacity-90">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-10 text-white">
                    <img src="{{ asset('images/brand/crovia-logo-light.svg') }}" alt="Crovia Sentinel" class="mb-8 h-14 w-auto">
                    <h1 class="max-w-xl text-4xl font-black tracking-normal">Inscription citoyen</h1>
                    <p class="mt-4 max-w-lg text-sm font-semibold leading-6 text-slate-200">
                        Chaque declaration est rattachee a un compte pour faciliter le suivi, les preuves et les relances par les equipes habilitees.
                    </p>
                </div>
            </div>

            <div class="flex items-center px-6 py-10 sm:px-10 lg:px-14">
                <div class="w-full">
                    <p class="text-xs font-black uppercase tracking-[0.24em] text-blue-700">Tracabilite citoyenne</p>
                    <h2 class="mt-3 text-3xl font-black tracking-normal text-slate-950">Creer mon compte</h2>

                    <form method="POST" action="{{ route('citizen.register') }}" class="mt-8 grid gap-5 md:grid-cols-2">
                        @csrf

                        <div>
                            <label for="first_name" class="text-sm font-bold text-slate-700">Prenom</label>
                            <input id="first_name" name="first_name" value="{{ old('first_name') }}" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-950 outline-none transition focus:border-blue-500 focus:bg-white">
                        </div>

                        <div>
                            <label for="last_name" class="text-sm font-bold text-slate-700">Nom</label>
                            <input id="last_name" name="last_name" value="{{ old('last_name') }}" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-950 outline-none transition focus:border-blue-500 focus:bg-white">
                        </div>

                        <div>
                            <label for="phone" class="text-sm font-bold text-slate-700">Telephone</label>
                            <input id="phone" name="phone" value="{{ old('phone') }}" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-950 outline-none transition focus:border-blue-500 focus:bg-white">
                        </div>

                        <div>
                            <label for="email" class="text-sm font-bold text-slate-700">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-950 outline-none transition focus:border-blue-500 focus:bg-white">
                        </div>

                        <div>
                            <label for="gender" class="text-sm font-bold text-slate-700">Genre</label>
                            <select id="gender" name="gender" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-950 outline-none transition focus:border-blue-500 focus:bg-white">
                                <option value="male" @selected(old('gender') === 'male')>Homme</option>
                                <option value="female" @selected(old('gender') === 'female')>Femme</option>
                                <option value="other" @selected(old('gender') === 'other')>Autre</option>
                            </select>
                        </div>

                        <div>
                            <label for="birth_date" class="text-sm font-bold text-slate-700">Date de naissance</label>
                            <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date') }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-950 outline-none transition focus:border-blue-500 focus:bg-white">
                        </div>

                        <div>
                            <label for="password" class="text-sm font-bold text-slate-700">Mot de passe</label>
                            <input id="password" name="password" type="password" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-950 outline-none transition focus:border-blue-500 focus:bg-white">
                        </div>

                        <div>
                            <label for="password_confirmation" class="text-sm font-bold text-slate-700">Confirmation</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-950 outline-none transition focus:border-blue-500 focus:bg-white">
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit" class="w-full rounded-2xl bg-blue-700 px-5 py-3 text-sm font-black text-white shadow-lg shadow-blue-900/15 transition hover:bg-blue-800">
                                Creer le compte
                            </button>
                        </div>
                    </form>

                    <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 text-sm font-semibold text-slate-600">
                        Deja inscrit ?
                        <a href="{{ route('login') }}" class="font-black text-blue-700 hover:text-blue-900">Se connecter</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
