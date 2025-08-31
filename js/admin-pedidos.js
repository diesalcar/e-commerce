document.addEventListener("DOMContentLoaded", function() {
    const tablaPedidos = document.getElementById("tabla-pedidos");

    // Función para cargar los pedidos desde el servidor
    function cargarPedidos() {
        fetch("./backend/controllers/OrderController.php?action=getAll")
            .then(response => response.json())
            .then(data => {
                tablaPedidos.innerHTML = ""; // Limpiar la tabla antes de llenarla
                data.forEach(pedido => {
                    const row = document.createElement("tr");
                    row.innerHTML = `
                        <td>${pedido.id}</td>
                        <td>${pedido.usuario}</td>
                        <td>$${pedido.total}</td>
                        <td>${pedido.estado}</td>
                        <td>
                            <button class="btn-eliminar" data-id="${pedido.id}">Eliminar</button>
                        </td>
                    `;
                    tablaPedidos.appendChild(row);
                });

                // Agregar eventos a los botones de eliminar
                document.querySelectorAll(".btn-eliminar").forEach(boton => {
                    boton.addEventListener("click", eliminarPedido);
                });
            })
            .catch(error => console.error("Error al cargar los pedidos:", error));
    }

    // Función para eliminar un pedido
    function eliminarPedido(e) {
        const pedidoId = e.target.getAttribute("data-id");

        Swal.fire({
            title: '¿Estás seguro?',
            text: 'Esta acción eliminará el pedido de forma permanente.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`./backend/controllers/OrderController.php?action=delete&id=${pedidoId}`, {
                    method: "DELETE"
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Error al eliminar el pedido");
                    }
                    Swal.fire('Eliminado', 'El pedido ha sido eliminado correctamente.', 'success');
                    cargarPedidos(); // Recargar la lista de pedidos
                })
                .catch(error => {
                    console.error("Error al eliminar el pedido:", error);
                    Swal.fire('Error', 'No se pudo eliminar el pedido.', 'error');
                });
            }
        });
    }

    // Cargar los pedidos al cargar la página
    cargarPedidos();
});
