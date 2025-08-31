document.addEventListener("DOMContentLoaded", function() {
    const tablaInventario = document.getElementById("tabla-inventario");

    // Función para cargar los productos del inventario desde el servidor
    function cargarInventario() {
        fetch("./backend/controllers/AdminInventoryController.php?action=getAdminProducts")
            .then(response => response.json())
            .then(data => {
                // Renderizar los productos en la tabla
                tablaInventario.innerHTML = data.map(producto => `
                    <tr>
                        <td>${producto.id}</td>
                        <td>${producto.titulo}</td>
                        <td>${producto.categoria}</td>
                        <td>$${producto.precio}</td>
                        <td>${producto.stock}</td>
                        <td>
                            <img src="${producto.imagen}" alt="${producto.titulo}" style="width: 50px; height: auto;">
                            <button class="btn-editar" data-id="${producto.id}">Editar</button>
                            <button class="btn-eliminar" data-id="${producto.id}">Eliminar</button>
                        </td>
                    </tr>
                `).join("");

                // Agregar eventos a los botones de eliminar y editar
                document.querySelectorAll(".btn-eliminar").forEach(button => {
                    button.addEventListener("click", () => eliminarProducto(button.dataset.id));
                });

                document.querySelectorAll(".btn-editar").forEach(button => {
                    button.addEventListener("click", () => editarProducto(button.closest("tr")));
                });
            })
            .catch(error => console.error("Error al cargar el inventario:", error));
    }

    // Función para eliminar un producto del inventario
    function eliminarProducto(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: 'Esta acción eliminará el producto de forma permanente.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`./backend/controllers/AdminInventoryController.php?action=delete&id=${id}`, { method: "DELETE" })
                    .then(response => {
                        if (!response.ok) throw new Error("Error al eliminar el producto");
                        Swal.fire('Eliminado', 'El producto ha sido eliminado correctamente.', 'success');
                        cargarInventario(); // Recargar el inventario
                    })
                    .catch(error => {
                        console.error("Error al eliminar el producto:", error);
                        Swal.fire('Error', 'No se pudo eliminar el producto.', 'error');
                    });
            }
        });
    }

    // Función para editar un producto del inventario
    function editarProducto(row) {
        // Obtener los datos del producto desde la fila de la tabla
        const producto = {
            id: row.querySelector("td:nth-child(1)").textContent,
            nombre: row.querySelector("td:nth-child(2)").textContent,
            categoria: row.querySelector("td:nth-child(3)").textContent,
            precio: row.querySelector("td:nth-child(4)").textContent.replace('$', ''),
            stock: row.querySelector("td:nth-child(5)").textContent
        };

        // Mostrar un formulario emergente para editar el producto
        Swal.fire({
            title: 'Editar Producto',
            html: `
                <input id="nombre" class="swal2-input" placeholder="Nombre" value="${producto.nombre}">
                <input id="precio" class="swal2-input" placeholder="Precio" type="number" value="${producto.precio}">
                <input id="categoria" class="swal2-input" placeholder="Categoría" value="${producto.categoria}">
                <input id="stock" class="swal2-input" placeholder="Stock" type="number" value="${producto.stock}">
            `,
            focusConfirm: false,
            showCancelButton: true,
            preConfirm: () => ({
                id: producto.id,
                nombre: document.getElementById('nombre').value,
                precio: document.getElementById('precio').value,
                categoria: document.getElementById('categoria').value,
                stock: document.getElementById('stock').value
            })
        }).then((result) => {
            if (result.isConfirmed) {
                // Enviar los datos actualizados al servidor
                fetch("./backend/controllers/AdminInventoryController.php?action=update", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: new URLSearchParams(result.value)
                })
                    .then(response => {
                        if (!response.ok) throw new Error("Error al actualizar el producto");
                        Swal.fire('Actualizado', 'El producto ha sido actualizado correctamente.', 'success');
                        cargarInventario(); // Recargar el inventario
                    })
                    .catch(error => {
                        console.error("Error al actualizar el producto:", error);
                        Swal.fire('Error', 'No se pudo actualizar el producto.', 'error');
                    });
            }
        });
    }

    // Cargar el inventario al cargar la página
    cargarInventario();
});
