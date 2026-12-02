document.addEventListener('DOMContentLoaded', () => {
    const intro = document.getElementById('welcome-intro');
    const skip = document.getElementById('intro-skip');
    if (!intro || intro.dataset.skipIntro === 'true') return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    let seen = false;
    try {
        seen = sessionStorage.getItem('cv-intro-v2') === '1';
    } catch (_) {
        seen = false;
    }
    if (seen) return;

    try {
        sessionStorage.setItem('cv-intro-v2', '1');
    } catch (_) {
        // Browsers may restrict session storage in private mode.
    }

    intro.hidden = false;
    intro.setAttribute('aria-hidden', 'false');
    document.body.classList.add('intro-active');
    requestAnimationFrame(() => intro.classList.add('is-visible'));

    let timer;
    let removed = false;
    const finish = () => {
        if (removed) return;
        removed = true;
        window.clearTimeout(timer);
        intro.classList.add('is-leaving');
        window.setTimeout(() => {
            intro.hidden = true;
            intro.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('intro-active');
        }, 450);
    };

    skip?.addEventListener('click', finish);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') finish();
    }, { once: true });
    timer = window.setTimeout(finish, 1850);
});
