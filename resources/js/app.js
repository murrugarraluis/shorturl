import './bootstrap';

const toggle = document.getElementById('darkToggle');
const html = document.documentElement;

toggle.addEventListener('click', () => {
    if (html.classList.contains('dark')) {
        html.classList.remove('dark');
        toggle.textContent = '🌙';
        localStorage.setItem('theme', 'light');
    } else {
        html.classList.add('dark');
        toggle.textContent = '☀️';
        localStorage.setItem('theme', 'dark');
    }
});

if (localStorage.getItem('theme') === 'dark') {
    html.classList.add('dark');
    toggle.textContent = '☀️';
} else {
    html.classList.remove('dark');
    toggle.textContent = '🌙';
}
