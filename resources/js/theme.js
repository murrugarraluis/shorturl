// resources/js/theme.js

function isDarkMode() {
    return document.documentElement.classList.contains('dark');
}

function enableDarkMode(toggle, onChange) {
    document.documentElement.classList.add('dark');
    toggle.textContent = '☀️';
    localStorage.setItem('theme', 'dark');
    if (onChange) onChange(toggle, 'dark');

}

function enableLightMode(toggle, onChange) {
    document.documentElement.classList.remove('dark');
    toggle.textContent = '🌙';
    localStorage.setItem('theme', 'light');
    if (onChange) onChange(toggle, 'light');
}

function applySavedTheme(toggle) {
    if (localStorage.getItem('theme') === 'dark') {
        enableDarkMode(toggle);
    } else {
        enableLightMode(toggle);
    }
}

export function initThemeToggle(toggleId = 'darkToggle', onChange = null) {
    const toggle = document.getElementById(toggleId);
    if (!toggle) return;

    toggle.addEventListener('click', () => {
        isDarkMode() ? enableLightMode(toggle,onChange) : enableDarkMode(toggle,onChange);
    });

    applySavedTheme(toggle);
}
