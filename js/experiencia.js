document.addEventListener('DOMContentLoaded', () => {
    const clock = document.querySelector('[data-login-clock]');
    if (clock) {
        const clockFormatter = new Intl.DateTimeFormat('es-PE', {
            timeZone: 'America/Lima',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        });
        function updateClock() {
            clock.textContent = `Perú · ${clockFormatter.format(new Date())}`;
        }
        updateClock();
        window.setInterval(updateClock, 30000);
    }

    const stage = document.querySelector('[data-feature-stage]');
    if (!stage) return;

    const tabs = Array.from(stage.querySelectorAll('[data-stage-tab]'));
    const content = document.getElementById('stage-content');
    const index = stage.querySelector('[data-stage-count]');
    const category = stage.querySelector('[data-stage-category]');
    const title = stage.querySelector('[data-stage-title]');
    const description = stage.querySelector('[data-stage-description]');
    const visualLabel = stage.querySelector('[data-stage-visual-label]');
    const visualTitle = stage.querySelector('[data-stage-visual-head]');

    const sections = {
        horarios: {
            count: '01', category: 'PLANIFICACIÓN',
            title: 'Todo tiene su momento.',
            description: 'Consulta los horarios asignados y organiza cada jornada de trabajo.',
            visual: 'PLANIFICACIÓN', visualTitle: 'Semana de trabajo'
        },
        asistencias: {
            count: '02', category: 'CONTROL DE ASISTENCIA',
            title: 'Cada jornada cuenta.',
            description: 'Registra entradas y salidas desde un mismo espacio, de forma ordenada.',
            visual: 'REGISTRO', visualTitle: 'Control diario'
        },
        reportes: {
            count: '03', category: 'SEGUIMIENTO',
            title: 'Información más clara.',
            description: 'Revisa la información de asistencia y facilita su seguimiento.',
            visual: 'RESUMEN', visualTitle: 'Vista de reportes'
        }
    };

    function selectStage(key, focus = false) {
        const selected = sections[key];
        if (!selected) return;
        stage.dataset.stage = key;
        index.innerHTML = `${selected.count} <span>/ 03</span>`;
        category.textContent = selected.category;
        title.textContent = selected.title;
        description.textContent = selected.description;
        visualLabel.textContent = selected.visual;
        visualTitle.textContent = selected.visualTitle;
        tabs.forEach((tab) => {
            const active = tab.dataset.stageTab === key;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
            if (active && focus) tab.focus();
        });
        content.setAttribute('aria-labelledby', `tab-${key}`);
        content.classList.remove('is-transitioning');
        void content.offsetWidth;
        content.classList.add('is-transitioning');
    }

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => selectStage(tab.dataset.stageTab));
        tab.addEventListener('keydown', (event) => {
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            let next = index;
            if (event.key === 'Home') next = 0;
            if (event.key === 'End') next = tabs.length - 1;
            if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
            if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
            selectStage(tabs[next].dataset.stageTab, true);
        });
    });
});
