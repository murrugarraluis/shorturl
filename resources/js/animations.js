import { animate, stagger } from "motion";

// Animación de título
export function animateTitle() {
    const title = document.querySelector("h1");
    if (!title) return;
    animate(
        title,
        { opacity: [0, 1], transform: ["translateY(-10px)", "translateY(0)"] },
        { duration: 0.6, easing: "ease-out" }
    );
}

// Animación del formulario
export function animateForm() {
    const form = document.querySelector("form");
    if (!form) return;
    animate(
        form,
        { opacity: [0, 1], transform: ["translateY(20px)", "translateY(0)"] },
        { duration: 0.6, delay: 0.2, easing: "ease-out" }
    );
}

// Animación del bloque de resultados
export function animateResult() {
    const result = document.querySelector("#result-card");
    if (!result) return;
    animate(
        result,
        { opacity: [0, 1], transform: ["translateY(20px) scale(0.95)", "translateY(0) scale(1)"] },
        { duration: 0.6, easing: "ease-out" }
    );
}

// Animación del bloque de errores
export function animateErrors() {
    const errorsBox = document.querySelector("#errors-box");
    if (!errorsBox) return;
    animate(
        errorsBox,
        { opacity: [0, 1], scale: [0.9, 1] },
        { duration: 0.4, easing: "ease-out" }
    );
}

// Animación de los botones de compartir
export function animateShareButtons() {
    const shareBtns = document.querySelectorAll(".share-btn");
    if (!shareBtns.length) return;
    animate(
        shareBtns,
        { opacity: [0, 1], transform: ["scale(0.8)", "scale(1)"] },
        { delay: stagger(0.1, { start: 0.4 }), duration: 0.4, easing: "ease-out" }
    );
}
