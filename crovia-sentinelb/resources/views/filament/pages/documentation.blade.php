<x-filament-panels::page>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>



    <div class="space-y-10">

        <section
            x-data="{show:false}"
            x-init="setTimeout(()=>show=true,300)"
            x-show="show"
            x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0 translate-y-10"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="rounded-3xl p-10 bg-gradient-to-r from-orange-500 to-red-600 text-white shadow-2xl">

            <h1 class="text-5xl font-bold">
                🛡️ Crovia Sentinel
            </h1>

            <p class="mt-4 text-xl">
                Centre Intelligent de Prévention et Gestion des Risques.
            </p>

        </section>
    </div>

        <div class="grid md:grid-cols-3 gap-6">

            @foreach([
                    'Incidents'=>'🚨',
                    'SOS'=>'🆘',
                    'Agences'=>'🏢',
                    'Dispatch'=>'🚔',
                    'Cartographie'=>'🗺️',
                    'IA'=>'🤖'
                ] as $module=>$icon)

                <div
                    x-data
                    x-transition
                    class="rounded-2xl border p-6 hover:scale-105 transition duration-300 shadow-lg">

                    <div class="text-4xl">
                        {{ $icon }}
                    </div>

                    <h3 class="font-bold text-xl mt-3">
                        {{ $module }}
                    </h3>

                </div>

            @endforeach

        </div>

        <div class="bg-white dark:bg-gray-900 rounded-3xl p-8 shadow">

            <h2 class="text-3xl font-bold mb-6">
             🏗 Architecture
            </h2>

            <div class="space-y-4">

                <div class="bg-orange-100 p-4 rounded-xl">
                 Citoyens
                </div>

                <div class="bg-blue-100 p-4 rounded-xl">
                    API Sentinel
                </div>

                <div class="bg-green-100 p-4 rounded-xl">
                    Agences
                </div>

                <div class="bg-red-100 p-4 rounded-xl">
                    Centre de Commandement
                </div>

            </div>

        </div>

        <div class="relative">

            <div class="absolute left-4 top-0 h-full w-1 bg-orange-500"></div>

                @foreach([
                    'Phase 1'=>'Dashboard Administratif',
                    'Phase 2'=>'Application Mobile',
                    'Phase 3'=>'Cartographie Temps Réel',
                    'Phase 4'=>'IA Prédictive',
                    'Phase 5'=>'Déploiement National'
                    ] as $phase=>$content)

                    <div class="relative pl-12 mb-10">

                        <div class="absolute left-0 w-8 h-8 bg-orange-500 rounded-full"></div>

                        <h3 class="font-bold">
                        {{ $phase }}
                        </h3>

                        <p>
                        {{ $content }}
                        </p>

                    </div>

                @endforeach

            </div>


            <div x-data="{open:null}" class="space-y-4">

                @foreach([
                    'Comment signaler un incident ?'=>'Via mobile ou web.',
                    'Comment fonctionne le SOS ?'=>'Transmission immédiate.',
                    'Les données sont-elles sécurisées ?'=>'Oui.'
                    ] as $q=>$a)

                    <div class="border rounded-xl">

                        <button
                            class="w-full p-4 text-left font-bold"
                            @click="open === '{{ $q }}'
                            ? open=null
                            : open='{{ $q }}'">

                            {{ $q }}

                        </button>

                        <div
                            x-show="open==='{{ $q }}'"
                            x-transition
                            class="p-4 border-t">

                            {{ $a }}

                        </div>

                    </div>

                @endforeach

            </div>

            <div class="grid grid-cols-4 gap-6">

                <div class="bg-orange-500 text-white p-6 rounded-2xl">
                    <h3>Incidents</h3>
                    <p class="text-4xl font-bold">
                    {{ \App\Models\Incident::count() }}
                    </p>
                </div>

                <div class="bg-blue-500 text-white p-6 rounded-2xl">
                    <h3>SOS</h3>
                    <p class="text-4xl font-bold">
                    {{ \App\Models\SosAlert::count() }}
                    </p>
                </div>

                <div class="bg-green-500 text-white p-6 rounded-2xl">
                    <h3>Agences</h3>
                    <p class="text-4xl font-bold">
                    {{ \App\Models\Agency::count() }}
                    </p>
                </div>

                <div class="bg-red-500 text-white p-6 rounded-2xl">
                    <h3>Disparitions</h3>
                    <p class="text-4xl font-bold">
                    {{ \App\Models\MissingPerson::count() }}
                    </p>
                </div>

            </div>

        </div>
</x-filament-panels::page>






