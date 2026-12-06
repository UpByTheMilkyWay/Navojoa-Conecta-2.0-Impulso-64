document.addEventListener("DOMContentLoaded", () => {

    const menu = document.getElementById("menuExtra");
    const boton = document.getElementById("menuExtraToggle");

    if (!menu || !boton) return;

    boton.addEventListener("click", () => {
        const abierto = menu.classList.toggle("abierto");

        boton.setAttribute("aria-expanded", abierto);
    });

    document.addEventListener("click", (evento) => {
        if (!menu.contains(evento.target)) {
            menu.classList.remove("abierto");
            boton.setAttribute("aria-expanded", "false");
        }
    });

    document.addEventListener("keydown", (evento) => {
        if (evento.key === "Escape") {
            menu.classList.remove("abierto");
            boton.setAttribute("aria-expanded", "false");
        }
    });

});