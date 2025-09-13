import './bootstrap';
import {initThemeToggle} from './theme';
import {
    animateTitle,
    animateForm,
    animateResult,
    animateErrors,
    animateShareButtons
} from './animations';

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle('darkToggle');

    animateTitle();
    animateForm();
    animateResult();
    animateErrors();
    animateShareButtons();
});
