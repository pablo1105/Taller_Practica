/**
 * scripts.js
 * Lógica del carrusel de imágenes.
 * Taller 2 — Programación Web
 */

(function () {
    "use strict";

    /* ── Estado ─────────────────────────────────────────────── */
    let indice       = 0;
    let autoPlayId   = null;
    const INTERVALO  = 5000; // ms entre cambios automáticos

    /* ── Referencias al DOM ─────────────────────────────────── */
    const slides     = document.querySelectorAll(".slide");
    const dots       = document.querySelectorAll(".dot");
    const thumbs     = document.querySelectorAll(".thumb");

    // Si no hay slides, no hay nada que hacer
    if (slides.length === 0) return;

    /* ── Función principal: ir a un slide por índice ─────────── */
    function irA(nuevoIndice) {
        // Quitar clases activas del slide y elementos de navegación actuales
        slides[indice].classList.remove("active");
        if (dots[indice])   dots[indice].classList.remove("active");
        if (thumbs[indice]) thumbs[indice].classList.remove("active");

        // Calcular índice con wrap-around
        indice = ((nuevoIndice % slides.length) + slides.length) % slides.length;

        // Activar el nuevo slide y sus controles
        slides[indice].classList.add("active");
        if (dots[indice])   dots[indice].classList.add("active");
        if (thumbs[indice]) thumbs[indice].classList.add("active");
    }

    /* ── Función pública: mover N pasos (±1) ────────────────── */
    function mover(paso) {
        reiniciarAutoPlay();
        irA(indice + paso);
    }

    /* ── Auto-play ───────────────────────────────────────────── */
    function iniciarAutoPlay() {
        autoPlayId = setInterval(function () {
            irA(indice + 1);
        }, INTERVALO);
    }

    function reiniciarAutoPlay() {
        clearInterval(autoPlayId);
        iniciarAutoPlay();
    }

    /* ── Teclado: flechas izq/der ─────────────────────────────── */
    document.addEventListener("keydown", function (e) {
        if (e.key === "ArrowLeft")  mover(-1);
        if (e.key === "ArrowRight") mover(1);
    });

    /* ── Swipe táctil ─────────────────────────────────────────── */
    const carousel = document.getElementById("carousel");
    if (carousel) {
        let touchStartX = 0;

        carousel.addEventListener("touchstart", function (e) {
            touchStartX = e.touches[0].clientX;
        }, { passive: true });

        carousel.addEventListener("touchend", function (e) {
            const diff = touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 40) {
                mover(diff > 0 ? 1 : -1);
            }
        }, { passive: true });
    }

    /* ── Exponer funciones globales (usadas en el HTML) ─────── */
    window.mover = mover;
    window.irA   = irA;

    /* ── Iniciar auto-play al cargar ─────────────────────────── */
    iniciarAutoPlay();

    /* ── Actualizar label del input file ─────────────────────── */
    const inputFile = document.getElementById("imagen");
    const labelText = document.querySelector(".file-label-text");
    if (inputFile && labelText) {
        inputFile.addEventListener("change", function () {
            labelText.textContent = this.files.length > 0
                ? this.files[0].name
                : "Elegir archivo…";
        });
    }

})();