import './bootstrap';

const themeStorageKey = 'theme';
const themeSwitchClass = 'theme-switching';
const themeSwitchDuration = 220;
let themeSwitchTimer;

function preferredDarkMode() {
    try {
        const stored = localStorage.getItem(themeStorageKey);

        if (stored === 'dark') {
            return true;
        }

        if (stored === 'light') {
            return false;
        }
    } catch {
        // Ignore storage access errors and fall back to the OS preference.
    }

    return window.matchMedia('(prefers-color-scheme: dark)').matches;
}

function applyTheme(dark) {
    document.documentElement.classList.toggle('dark', dark);
    document.documentElement.dataset.theme = dark ? 'dark' : 'light';

    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.setAttribute('aria-pressed', dark ? 'true' : 'false');

        toggle.querySelectorAll('[data-theme-icon]').forEach((icon) => {
            icon.hidden = icon.dataset.themeIcon === (dark ? 'light' : 'dark');
        });
    });
}

function syncThemeSwitch(callback) {
    document.documentElement.classList.add(themeSwitchClass);
    clearTimeout(themeSwitchTimer);

    requestAnimationFrame(() => {
        callback();

        themeSwitchTimer = window.setTimeout(() => {
            document.documentElement.classList.remove(themeSwitchClass);
        }, themeSwitchDuration);
    });
}

function persistTheme(dark) {
    try {
        localStorage.setItem(themeStorageKey, dark ? 'dark' : 'light');
    } catch {
        // Theme still changes for the current page even when storage is unavailable.
    }
}

document.addEventListener('DOMContentLoaded', () => {
    applyTheme(document.documentElement.classList.contains('dark') || preferredDarkMode());

    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const dark = !document.documentElement.classList.contains('dark');

            syncThemeSwitch(() => {
                applyTheme(dark);
                persistTheme(dark);
            });
        });
    });
});
