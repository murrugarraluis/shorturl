import './bootstrap';
import {initThemeToggle} from './theme';
import {
    animateTitle,
    animateForm,
    animateResult,
    animateErrors,
    animateShareButtons,
    animateThemeToggle
} from './animations';

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle('darkToggle', (toggle, mode) => {
        animateThemeToggle(toggle);
    });

    animateTitle();
    animateForm();
    animateResult();
    animateErrors();
    animateShareButtons();
});
