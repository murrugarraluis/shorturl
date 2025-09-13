// resources/js/theme.js

function isDarkMode() {
    return document.documentElement.classList.contains('dark');
}

function enableDarkMode(toggle) {
    document.documentElement.classList.add('dark');
    toggle.textContent = '☀️';
    localStorage.setItem('theme', 'dark');

}

function enableLightMode(toggle) {
    document.documentElement.classList.remove('dark');
    toggle.textContent = '🌙';
    localStorage.setItem('theme', 'light');
}

function applySavedTheme(toggle) {
    if (localStorage.getItem('theme') === 'dark') {
        enableDarkMode(toggle);
    } else {
        enableLightMode(toggle);
    }
}

export function initThemeToggle(toggleId = 'darkToggle') {
    const toggle = document.getElementById(toggleId);
    if (!toggle) return;

    toggle.addEventListener('click', () => {
        isDarkMode() ? enableLightMode(toggle) : enableDarkMode(toggle);
    });

    applySavedTheme(toggle);
}
