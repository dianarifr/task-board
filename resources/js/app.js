import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const root = document.documentElement;
const toggle = document.querySelector('[data-theme-toggle]');

const systemQuery = window.matchMedia('(prefers-color-scheme: dark)');

systemQuery.addEventListener('change', (event) => {
    if (root.dataset.themePreference === 'system') {
        root.dataset.theme = event.matches ? 'dark' : 'light';
    }
});

if (toggle !== null) {
    const label = toggle.querySelector('[data-theme-label]');

    const sync = () => {
        const isDark = root.dataset.theme === 'dark';

        toggle.setAttribute('aria-pressed', String(isDark));

        if (label !== null) {
            label.textContent = isDark ? 'Tema terang' : 'Tema gelap';
        }
    };

    sync();

    toggle.addEventListener('click', async () => {
        const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
        const previous = root.dataset.theme;

        root.dataset.theme = next;
        root.dataset.themePreference = next;
        sync();

        try {
            const response = await fetch(toggle.dataset.url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ theme: next }),
            });

            if (! response.ok) {
                throw new Error('Tema gagal disimpan.');
            }
        } catch {
            root.dataset.theme = previous;
            sync();
        }
    });
}