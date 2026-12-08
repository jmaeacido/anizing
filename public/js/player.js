(() => {
    const player = document.getElementById('anime-player');
    const externalPlayer = document.getElementById('external-player');
    if (!player && !externalPlayer) return;
    const progressTarget = player || externalPlayer;
    const url = progressTarget.dataset.progressUrl;
    const token = document.querySelector('meta[name="csrf-token"]').content;

    if (externalPlayer) {
        const start = Number(externalPlayer.dataset.start || 0);
        if (start <= 0) {
            fetch(url, {
                method: 'PUT',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token},
                body: JSON.stringify({position_seconds: 1, duration_seconds: Number(externalPlayer.dataset.duration || 1440)})
            });
        }
        return;
    }

    let lastSavedAt = 0;
    let saving = false;

    const saveProgress = async (force = false) => {
        const now = Date.now();
        if (!force && (saving || now - lastSavedAt < 10000)) return;
        if (!Number.isFinite(player.duration) || player.duration <= 0) return;
        saving = true;
        try {
            await fetch(url, {
                method: 'PUT',
                credentials: 'same-origin',
                keepalive: force,
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token},
                body: JSON.stringify({position_seconds: Math.floor(player.currentTime), duration_seconds: Math.floor(player.duration)})
            });
            lastSavedAt = Date.now();
        } finally { saving = false; }
    };

    player.addEventListener('loadedmetadata', () => {
        const start = Number(player.dataset.start || 0);
        if (start > 5 && start < player.duration - 10) player.currentTime = start;
    }, {once: true});
    player.addEventListener('timeupdate', () => saveProgress(false));
    player.addEventListener('pause', () => saveProgress(true));
    player.addEventListener('ended', () => saveProgress(true));
    window.addEventListener('pagehide', () => saveProgress(true));
})();
