@extends('layouts.citizen')

@section('content')
<div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(16,185,129,0.11),_transparent_32%),linear-gradient(135deg,_#f8fafc_0%,_#f1f5f9_100%)] px-4 py-10 sm:px-6 lg:px-8">
    <div class="mx-auto flex max-w-7xl flex-col gap-8">
        <section class="overflow-hidden rounded-[2rem] border border-slate-200/80 bg-white/80 p-8 shadow-[0_30px_90px_-35px_rgba(15,23,42,0.35)] backdrop-blur-xl sm:p-10">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl space-y-4">
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-700">
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        Alertes en temps réel
                    </div>
                    <div>
                        <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                            Suivez les alertes importantes en toute sérénité
                        </h1>
                        <p class="mt-3 text-lg leading-8 text-slate-600">
                            Une vue claire, élégante et confortable pour consulter rapidement les incidents urgents et les mises à jour de sécurité.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50/80 px-5 py-4 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Dernière mise à jour</p>
                    <p class="mt-1 text-xl font-semibold text-slate-900">Il y a 2 minutes</p>
                </div>
            </div>
        </section>

        <section class="grid gap-6 xl:grid-cols-[1.25fr_0.75fr]">
            <div class="space-y-6">
                <div class="rounded-[1.75rem] border border-slate-200/80 bg-white/90 p-6 shadow-[0_20px_60px_-25px_rgba(15,23,42,0.24)] backdrop-blur-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-semibold text-slate-900">Alertes récentes</h2>
                            <p class="mt-1 text-sm text-slate-500">Les dernières notifications à surveiller</p>
                        </div>
                        <a href="#" class="text-sm font-semibold text-slate-700 transition hover:text-slate-900">
                            Voir tout
                        </a>
                    </div>

                    <div class="mt-6 space-y-4">
                        <div class="rounded-2xl border border-rose-200 bg-rose-50/80 p-5 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-rose-700">Inondation à Abidjan</p>
                                    <p class="mt-1 text-sm text-slate-600">Risque élevé • Intervention requise rapidement</p>
                                </div>
                                <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-rose-600 shadow-sm">
                                    Urgent
                                </span>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-amber-200 bg-amber-50/80 p-5 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-amber-700">Coupure d’électricité</p>
                                    <p class="mt-1 text-sm text-slate-600">Zone Nord • Maintenance en cours</p>
                                </div>
                                <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-amber-600 shadow-sm">
                                    Moyen
                                </span>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-5 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-emerald-700">Mission de sécurité terminée</p>
                                    <p class="mt-1 text-sm text-slate-600">Aucune action supplémentaire requise</p>
                                </div>
                                <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-emerald-600 shadow-sm">
                                    Résolu
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-[1.75rem] border border-slate-200/80 bg-slate-900 p-7 text-slate-100 shadow-[0_20px_60px_-25px_rgba(15,23,42,0.4)]">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium uppercase tracking-[0.25em] text-slate-400">Résumé</p>
                        <h2 class="mt-2 text-xl font-semibold text-white">Vue d’ensemble</h2>
                    </div>
                    <div class="rounded-full bg-white/10 px-3 py-1 text-sm font-medium text-slate-200">
                        Premium
                    </div>
                </div>

                <div class="mt-8 space-y-4">
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <p class="text-sm text-slate-300">Alertes actives</p>
                        <p class="mt-1 text-3xl font-semibold text-white">24</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <p class="text-sm text-slate-300">Interventions en cours</p>
                        <p class="mt-1 text-3xl font-semibold text-white">8</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <p class="text-sm text-slate-300">Taux de résolution</p>
                        <p class="mt-1 text-3xl font-semibold text-white">92%</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
