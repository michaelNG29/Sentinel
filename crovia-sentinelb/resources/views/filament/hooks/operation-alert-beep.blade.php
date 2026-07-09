<script>
    (() => {
        const endpoint = @json(route('admin.operation-alerts.unread-count'));
        const storageKey = 'crovia-operation-alert-count';
        let lastCount = Number(window.localStorage.getItem(storageKey) || 0);
        let hasBaseline = window.localStorage.getItem(storageKey) !== null;
        let audioContext = null;
        let audioUnlocked = false;

        const unlockAudio = () => {
            try {
                const AudioContext = window.AudioContext || window.webkitAudioContext;

                if (! AudioContext) {
                    return;
                }

                audioContext = audioContext || new AudioContext();

                if (audioContext.state === 'suspended') {
                    audioContext.resume();
                }

                audioUnlocked = true;
            } catch (error) {
                audioUnlocked = false;
            }
        };

        const beep = () => {
            if (! audioUnlocked || ! audioContext) {
                return;
            }

            const oscillator = audioContext.createOscillator();
            const gain = audioContext.createGain();
            oscillator.type = 'sine';
            oscillator.frequency.setValueAtTime(880, audioContext.currentTime);
            gain.gain.setValueAtTime(0.0001, audioContext.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.16, audioContext.currentTime + 0.015);
            gain.gain.exponentialRampToValueAtTime(0.0001, audioContext.currentTime + 0.16);
            oscillator.connect(gain);
            gain.connect(audioContext.destination);
            oscillator.start();
            oscillator.stop(audioContext.currentTime + 0.18);
        };

        const checkAlerts = async () => {
            try {
                const response = await fetch(endpoint, {
                    credentials: 'same-origin',
                    headers: {
                        Accept: 'application/json',
                    },
                });

                if (! response.ok) {
                    return;
                }

                const payload = await response.json();
                const nextCount = Number(payload.count || 0);

                if (hasBaseline && nextCount > lastCount) {
                    beep();
                }

                hasBaseline = true;
                lastCount = nextCount;
                window.localStorage.setItem(storageKey, String(nextCount));
            } catch (error) {
                //
            }
        };

        window.addEventListener('pointerdown', unlockAudio, { once: true });
        window.addEventListener('keydown', unlockAudio, { once: true });

        setTimeout(checkAlerts, 2500);
        window.setInterval(checkAlerts, 10000);
    })();
</script>
