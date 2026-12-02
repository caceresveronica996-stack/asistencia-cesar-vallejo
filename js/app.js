document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('[data-menu-toggle]');
    const overlay = document.querySelector('[data-close-menu]');

    function closeMenu() {
        document.body.classList.remove('menu-open');
        menuButton?.setAttribute('aria-expanded', 'false');
    }

    menuButton?.addEventListener('click', () => {
        const isOpen = document.body.classList.toggle('menu-open');
        menuButton.setAttribute('aria-expanded', String(isOpen));
    });

    overlay?.addEventListener('click', closeMenu);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeMenu();
    });

    for (const button of document.querySelectorAll('[data-password-toggle]')) {
        button.addEventListener('click', () => {
            const field = button.parentElement.querySelector('input');
            const showing = field.type === 'password';
            field.type = showing ? 'text' : 'password';
            button.textContent = showing ? 'Ocultar' : 'Mostrar';
            button.setAttribute('aria-pressed', String(showing));
            button.setAttribute('aria-label', showing ? 'Ocultar contraseña' : 'Mostrar contraseña');
        });
    }

    for (const input of document.querySelectorAll('[data-filter-input]')) {
        const table = document.getElementById(input.dataset.filterInput);
        if (!table) continue;

        const rows = [...table.querySelectorAll('[data-filter-row]')];
        const emptyRow = table.querySelector('[data-no-match]');

        input.addEventListener('input', () => {
            const term = input.value.toLocaleLowerCase('es').trim();
            let matches = 0;

            for (const row of rows) {
                const visible = row.textContent.toLocaleLowerCase('es').includes(term);
                row.hidden = !visible;
                if (visible) matches++;
            }

            if (emptyRow) emptyRow.hidden = matches !== 0 || rows.length === 0;
        });
    }

    for (const form of document.querySelectorAll('form[data-confirm]')) {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    }

    const loginForm = document.querySelector('[data-login-form]');
    if (loginForm) {
        loginForm.addEventListener('submit', () => {
            const submit = loginForm.querySelector('button[type="submit"]');
            if (!submit) return;
            submit.setAttribute('aria-busy', 'true');
            submit.querySelector('[data-submit-label]').textContent = 'Verificando acceso…';
        });
    }

    const clock = document.querySelector('[data-clock]');
    if (clock) {
        const format = new Intl.DateTimeFormat('es-PE', {
            timeZone: 'America/Lima',
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
        });
        const updateClock = () => {
            clock.textContent = format.format(new Date());
        };
        updateClock();
        window.setInterval(updateClock, 30_000);
    }

    document.querySelectorAll('.alert').forEach((alert) => {
        alert.setAttribute('role', 'status');
    });
});

// Copiar contraseña temporal a portapapeles por acción expresa del administrador.
document.addEventListener('click', async (evento) => {
    const boton = evento.target.closest('[data-copy-target]');
    if (!boton) return;
    const campo = document.getElementById(boton.dataset.copyTarget);
    if (!campo) return;
    try {
        if (navigator.clipboard && window.isSecureContext) await navigator.clipboard.writeText(campo.value);
        else { campo.focus(); campo.select(); document.execCommand('copy'); }
        const antes = boton.textContent; boton.textContent = 'Copiado';
        window.setTimeout(() => { boton.textContent = antes; }, 1800);
    } catch { boton.textContent = 'Selecciona y copia la clave'; campo.select(); }
});
