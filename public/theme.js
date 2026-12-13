const root = document.documentElement;
let theme = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';

try {
    theme = localStorage.getItem('theme') || theme;
} catch {
    // Storage can be disabled when opening a local file.
}
root.dataset.theme = theme;

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('#theme');
    if (!toggle) return;
    toggle.setAttribute('aria-pressed', String(theme === 'dark'));
    toggle.addEventListener('click', () => {
        theme = theme === 'dark' ? 'light' : 'dark';
        root.dataset.theme = theme;
        toggle.setAttribute('aria-pressed', String(theme === 'dark'));
        try {
            localStorage.setItem('theme', theme);
        } catch {
            // The selection still applies to this page.
        }
    });
});
