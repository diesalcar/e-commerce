// Seleccionar los elementos del DOM necesarios
const openMenu = document.querySelector("#open-menu");
const closeMenu = document.querySelector("#close-menu");
const aside = document.querySelector("aside");

// Abrir el menú lateral al hacer clic en el botón de abrir
openMenu.addEventListener("click", () => {
    aside.classList.add("aside-visible"); // Agregar clase para mostrar el menú
});

// Cerrar el menú lateral al hacer clic en el botón de cerrar
closeMenu.addEventListener("click", () => {
    aside.classList.remove("aside-visible"); // Remover clase para ocultar el menú
});