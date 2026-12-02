// Botones Mostrar / Ocultar para formularios de contrasenas.
// No modifica datos, verificaciones ni el almacenamiento de claves.
document.addEventListener('DOMContentLoaded', () => {
    // El login y el registro de personal ya cuentan con sus propios botones.
    const fields = document.querySelectorAll('input[type="password"]');
    for (const input of fields) {
        const parent = input.parentElement;
        if (parent && parent.querySelector('[data-password-toggle]')) continue;

        // El contenedor mantiene el boton junto al campo en todas las pantallas.
        const wrapper = document.createElement('div');
        wrapper.className = 'cv-pass-field';
        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'cv-pass-toggle';
        button.setAttribute('aria-pressed', 'false');
        button.setAttribute('aria-label', 'Mostrar contraseña');
        const label = document.createElement('span');
        label.textContent = 'Mostrar';
        button.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>';
        button.appendChild(label);
        wrapper.appendChild(button);

        button.addEventListener('click', () => {
            const isVisible = input.type === 'password';
            input.type = isVisible ? 'text' : 'password';
            label.textContent = isVisible ? 'Ocultar' : 'Mostrar';
            button.setAttribute('aria-label', isVisible ? 'Ocultar contraseña' : 'Mostrar contraseña');
            button.setAttribute('aria-pressed', String(isVisible));
            input.focus({preventScroll: true});
        });
    }
});
