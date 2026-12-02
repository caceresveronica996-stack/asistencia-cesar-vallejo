document.addEventListener('DOMContentLoaded', () => {
    const clock = document.querySelector('[data-mark-clock]');
    if (clock) {
        const parts = clock.textContent.trim().split(':').map(Number);
        const baseSeconds = parts[0] * 3600 + parts[1] * 60 + parts[2];
        const start = performance.now();
        setInterval(() => {
            let seconds = (baseSeconds + Math.floor((performance.now() - start) / 1000)) % 86400;
            clock.textContent = [Math.floor(seconds / 3600), Math.floor(seconds % 3600 / 60), seconds % 60]
                .map(value => String(value).padStart(2, '0')).join(':');
        }, 1000);
    }
});
