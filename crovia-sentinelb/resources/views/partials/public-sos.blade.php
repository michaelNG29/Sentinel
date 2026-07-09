<div class="fixed bottom-5 right-5 z-[70]">
    <button
        id="public-sos-open"
        type="button"
        class="flex h-16 w-16 items-center justify-center rounded-full bg-red-600 text-sm font-black uppercase text-white shadow-[0_22px_60px_-18px_rgba(220,38,38,0.85)] ring-4 ring-red-100 transition hover:bg-red-700 focus:outline-none focus:ring-red-300"
        aria-label="Envoyer un SOS"
    >
        SOS
    </button>
</div>

<div id="public-sos-modal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/65 px-4 backdrop-blur-sm">
    <div class="w-full max-w-lg overflow-hidden rounded-3xl bg-white shadow-[0_30px_90px_-30px_rgba(15,23,42,0.45)]">
        <div class="bg-red-600 px-6 py-5 text-white">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.28em] text-red-100">Alerte urgente</p>
                    <h2 class="mt-2 text-2xl font-black">Envoyer un SOS</h2>
                </div>
                <button id="public-sos-close" type="button" class="rounded-full bg-white/15 px-3 py-1 text-sm font-black text-white">
                    Fermer
                </button>
            </div>
        </div>

        @auth
            <form method="POST" action="{{ route('sos.store') }}" id="public-sos-form" class="space-y-5 p-6">
                @csrf

                <div class="space-y-2">
                    <label for="public-sos-type" class="text-sm font-bold text-slate-700">Type d'urgence</label>
                    <select id="public-sos-type" name="emergency_type" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-900 outline-none focus:border-red-400 focus:bg-white">
                        <option value="accident">Accident</option>
                        <option value="medical">Urgence medicale</option>
                        <option value="fire">Incendie</option>
                        <option value="crime">Securite / crime</option>
                        <option value="other">Autre urgence</option>
                    </select>
                </div>

                <input id="public-sos-latitude" name="latitude" type="hidden">
                <input id="public-sos-longitude" name="longitude" type="hidden">

                <div class="rounded-2xl border border-red-100 bg-red-50 p-4 text-sm leading-6 text-red-900">
                    <p id="public-sos-status" class="font-semibold">
                        Appuyez sur "Valider ma position" pour recuperer votre GPS.
                    </p>
                    <p class="mt-1 text-red-700">
                        Apres validation, un decompte de 5 secondes demarre avant l'envoi. Vous pouvez annuler pendant ce delai.
                    </p>
                </div>

                <div id="public-sos-countdown" class="hidden rounded-2xl border border-slate-200 bg-slate-950 px-5 py-4 text-center text-white">
                    <p class="text-sm font-semibold text-slate-300">Envoi du SOS dans</p>
                    <p id="public-sos-countdown-value" class="mt-1 text-5xl font-black">5</p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <button id="public-sos-locate" type="button" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-black text-slate-800 transition hover:bg-slate-50">
                        Valider ma position
                    </button>
                    <button id="public-sos-submit" type="button" disabled class="rounded-2xl bg-red-600 px-4 py-3 text-sm font-black text-white opacity-50 transition hover:bg-red-700 disabled:cursor-not-allowed">
                        Confirmer le SOS
                    </button>
                </div>

                <button id="public-sos-cancel" type="button" class="hidden w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-black text-slate-700">
                    Annuler l'envoi
                </button>
            </form>
        @else
            <div class="space-y-5 p-6">
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-semibold leading-6 text-amber-950">
                    Vous devez etre connecte avec un compte citoyen pour envoyer un SOS. Cela permet de rattacher l'alerte a votre identite et de garder une trace complete.
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('login') }}" class="rounded-2xl bg-red-600 px-4 py-3 text-center text-sm font-black text-white transition hover:bg-red-700">
                        Se connecter
                    </a>
                    <a href="{{ route('register') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-center text-sm font-black text-slate-800 transition hover:bg-slate-50">
                        Creer un compte
                    </a>
                </div>
            </div>
        @endauth
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('public-sos-modal');
        const open = document.getElementById('public-sos-open');
        const close = document.getElementById('public-sos-close');
        const locate = document.getElementById('public-sos-locate');
        const submit = document.getElementById('public-sos-submit');
        const cancel = document.getElementById('public-sos-cancel');
        const form = document.getElementById('public-sos-form');
        const latitude = document.getElementById('public-sos-latitude');
        const longitude = document.getElementById('public-sos-longitude');
        const status = document.getElementById('public-sos-status');
        const countdown = document.getElementById('public-sos-countdown');
        const countdownValue = document.getElementById('public-sos-countdown-value');
        let timer = null;

        const showModal = () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        const hideModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        const resetCountdown = () => {
            if (timer) {
                window.clearInterval(timer);
            }

            timer = null;
            countdown?.classList.add('hidden');
            cancel?.classList.add('hidden');

            if (submit) {
                submit.disabled = !(latitude?.value && longitude?.value);
            }
        };

        open?.addEventListener('click', showModal);
        close?.addEventListener('click', () => {
            resetCountdown();
            hideModal();
        });
        cancel?.addEventListener('click', () => {
            resetCountdown();

            if (status) {
                status.textContent = 'Envoi annule. Vous pouvez confirmer a nouveau si necessaire.';
            }
        });

        locate?.addEventListener('click', function () {
            resetCountdown();

            if (! navigator.geolocation) {
                status.textContent = 'La geolocalisation n est pas disponible sur ce navigateur.';
                return;
            }

            locate.disabled = true;
            status.textContent = 'Validation de votre position en cours...';

            navigator.geolocation.getCurrentPosition(function (position) {
                latitude.value = position.coords.latitude.toFixed(7);
                longitude.value = position.coords.longitude.toFixed(7);
                status.textContent = 'Position validee. Vous pouvez confirmer le SOS.';
                submit.disabled = false;
                submit.classList.remove('opacity-50');
                locate.disabled = false;
            }, function () {
                status.textContent = 'Position non recuperee. Autorisez le GPS puis reessayez.';
                locate.disabled = false;
            }, {
                enableHighAccuracy: true,
                timeout: 12000,
                maximumAge: 60000,
            });
        });

        submit?.addEventListener('click', function () {
            if (! latitude?.value || ! longitude?.value || timer || ! form) {
                return;
            }

            let remaining = 5;
            countdownValue.textContent = remaining;
            countdown.classList.remove('hidden');
            cancel.classList.remove('hidden');
            submit.disabled = true;
            status.textContent = 'SOS valide. Envoi automatique apres le decompte.';

            timer = window.setInterval(function () {
                remaining -= 1;
                countdownValue.textContent = remaining;

                if (remaining <= 0) {
                    window.clearInterval(timer);
                    form.submit();
                }
            }, 1000);
        });
    });
</script>
@endpush
