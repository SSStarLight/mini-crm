document.querySelectorAll('[data-drag-scroll]').forEach((container) => {
    let activePointerId = null;
    let pointerStartX = 0;
    let scrollStart = 0;
    let didDrag = false;
    let suppressClick = false;

    const updateScrollHint = () => {
        const hasOverflow = container.scrollWidth > container.clientWidth + 1;
        container.classList.toggle('has-horizontal-overflow', hasOverflow);

        if (!container.hasAttribute('data-scroll-hint')) {
            return;
        }

        let hint = container.previousElementSibling;

        if (!hint || !hint.classList.contains('drag-scroll-hint')) {
            hint = document.createElement('p');
            hint.className = 'drag-scroll-hint';
            hint.setAttribute('aria-hidden', 'true');
            hint.textContent = 'Geser tabel ke samping atau tarik untuk melihat semua kolom';
            container.before(hint);
        }

        hint.hidden = !hasOverflow;
    };

    container.addEventListener('pointerdown', (event) => {
        if (event.pointerType !== 'mouse' || event.button !== 0 || container.scrollWidth <= container.clientWidth) {
            return;
        }

        activePointerId = event.pointerId;
        pointerStartX = event.clientX;
        scrollStart = container.scrollLeft;
        didDrag = false;
    });

    window.addEventListener('pointermove', (event) => {
        if (event.pointerId !== activePointerId) {
            return;
        }

        const distance = event.clientX - pointerStartX;

        if (Math.abs(distance) > 4) {
            didDrag = true;
            container.classList.add('is-dragging');

            if (!container.hasPointerCapture(event.pointerId)) {
                container.setPointerCapture(event.pointerId);
            }

            event.preventDefault();
            container.scrollLeft = scrollStart - distance;
        }
    });

    const stopDragging = (event) => {
        if (event.pointerId !== activePointerId) {
            return;
        }

        activePointerId = null;
        suppressClick = didDrag;
        container.classList.remove('is-dragging');

        if (suppressClick) {
            window.setTimeout(() => {
                suppressClick = false;
            }, 0);
        }
    };

    window.addEventListener('pointerup', stopDragging);
    window.addEventListener('pointercancel', stopDragging);
    container.addEventListener('lostpointercapture', stopDragging);
    container.addEventListener('click', (event) => {
        if (!suppressClick) {
            return;
        }

        event.preventDefault();
        event.stopPropagation();
        suppressClick = false;
    }, true);
    container.addEventListener('dragstart', (event) => event.preventDefault());

    updateScrollHint();
    window.addEventListener('resize', updateScrollHint);
});

const sidebar = document.querySelector('#app-sidebar');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const appShell = document.querySelector('.app-shell');
const sidebarStorageKey = 'ceria-sidebar-collapsed';

if (sidebar && sidebarToggle) {
    const setSidebarCollapsed = (isCollapsed) => {
        sidebar.classList.toggle('collapsed', isCollapsed);
        sidebar.classList.toggle('expanded', !isCollapsed);
        appShell?.classList.toggle('sidebar-mini-mode', isCollapsed);
        sidebarToggle.setAttribute('aria-expanded', String(!isCollapsed));
        sidebarToggle.setAttribute(
            'aria-label',
            isCollapsed ? 'Luaskan sidebar' : 'Ciutkan sidebar',
        );
        sidebarToggle.querySelector('span').textContent = isCollapsed ? '▶' : '◀';
    };

    setSidebarCollapsed(localStorage.getItem(sidebarStorageKey) === 'true');

    sidebarToggle.addEventListener('click', () => {
        const isCollapsed = !sidebar.classList.contains('collapsed');

        setSidebarCollapsed(isCollapsed);
        localStorage.setItem(sidebarStorageKey, String(isCollapsed));
    });
}
