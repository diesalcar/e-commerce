// Variable para almacenar los productos obtenidos del servidor
let productos = [];

// Obtener los productos desde el servidor
fetch("./backend/controllers/ProductController.php")
    .then(response => response.ok ? response.json() : Promise.reject('Error fetching products'))
    .then(data => {
        productos = data; // Almacenar los productos en la variable
        cargarProductos(productos); // Renderizar los productos en la página
    })
    .catch(error => console.error(error));

// Seleccionar elementos del DOM necesarios
const contenedorProductos = document.querySelector("#contenedor-productos");
const botonesCategorias = document.querySelectorAll(".boton-categoria");
const tituloPrincipal = document.querySelector("#titulo-principal");
let botonesAgregar = [];
const numerito = document.querySelector("#numerito");

// Cerrar el menú lateral al hacer clic en una categoría
botonesCategorias.forEach(boton => boton.addEventListener("click", () => {
    aside.classList.remove("aside-visible");
}));

// Función para renderizar los productos en la página
function cargarProductos(productosElegidos) {
    contenedorProductos.innerHTML = productosElegidos.map(producto => `
        <div class="producto">
            <img class="producto-imagen" src="${producto.imagen}" alt="${producto.titulo}">
            <div class="producto-detalles">
                <h3 class="producto-titulo">${producto.titulo}</h3>
                <p class="producto-precio">$${producto.precio}</p>
                <button class="producto-agregar" id="${producto.id}">Agregar</button>
            </div>
        </div>
    `).join("");

    actualizarBotonesAgregar(); // Actualizar los eventos de los botones de agregar
}

// Filtrar productos por categoría al hacer clic en un botón de categoría
botonesCategorias.forEach(boton => {
    boton.addEventListener("click", (e) => {
        botonesCategorias.forEach(boton => boton.classList.remove("active")); // Quitar clase activa de todos los botones
        e.currentTarget.classList.add("active"); // Agregar clase activa al botón seleccionado

        const productosFiltrados = e.currentTarget.id === "todos"
            ? productos // Mostrar todos los productos
            : productos.filter(producto => producto.categoria === e.currentTarget.id); // Filtrar por categoría

        tituloPrincipal.innerText = e.currentTarget.id === "todos" ? "Todos los productos" : e.currentTarget.textContent.trim();
        cargarProductos(productosFiltrados); // Renderizar los productos filtrados
    });
});

// Actualizar los eventos de los botones de agregar al carrito
function actualizarBotonesAgregar() {
    botonesAgregar = document.querySelectorAll(".producto-agregar");
    botonesAgregar.forEach(boton => boton.addEventListener("click", agregarAlCarrito));
}

// Obtener los productos almacenados en el carrito desde localStorage
let productosEnCarrito = JSON.parse(localStorage.getItem("productos-en-carrito")) || [];

// Función para agregar un producto al carrito
function agregarAlCarrito(e) {
    const idBoton = e.currentTarget.id; // Obtener el ID del producto
    const productoAgregado = productos.find(producto => producto.id == idBoton); // Buscar el producto en la lista

    const productoExistente = productosEnCarrito.find(producto => producto.id == idBoton);
    if (productoExistente) {
        productoExistente.cantidad++; // Incrementar la cantidad si ya está en el carrito
    } else {
        productoAgregado.cantidad = 1; // Agregar el producto con cantidad inicial de 1
        productosEnCarrito.push(productoAgregado);
    }

    actualizarNumerito(); // Actualizar el contador del carrito
    localStorage.setItem("productos-en-carrito", JSON.stringify(productosEnCarrito)); // Guardar el carrito en localStorage

    // Mostrar notificación de producto agregado
    Toastify({
        text: "Producto agregado",
        duration: 3000,
        close: true,
        gravity: "top",
        position: "right",
        style: {
            background: "linear-gradient(to right, #4b33a8, #785ce9)",
            borderRadius: "2rem",
            textTransform: "uppercase",
            fontSize: ".75rem"
        }
    }).showToast();
}

// Actualizar el contador del carrito
function actualizarNumerito() {
    numerito.innerText = productosEnCarrito.reduce((acc, producto) => acc + producto.cantidad, 0);
}