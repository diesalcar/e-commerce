document.addEventListener("DOMContentLoaded", function() {
    const tablaUsuarios = document.getElementById("tabla-usuarios");
    const formAgregarUsuario = document.getElementById("form-agregar-usuario");

    // Función para cargar los usuarios desde el servidor
    function cargarUsuarios() {
        fetch("./backend/controllers/UserController.php?action=getAll")
            .then(response => response.json())
            .then(data => {
                tablaUsuarios.innerHTML = ""; // Limpiar la tabla antes de llenarla
                data.forEach(usuario => {
                    const row = document.createElement("tr");
                    row.innerHTML = `
                        <td>${usuario.id}</td>
                        <td>${usuario.nombre}</td>
                        <td>${usuario.email}</td>
                        <td>${usuario.rol}</td>
                        <td>
                            <button class="btn-eliminar" data-id="${usuario.id}">Eliminar</button>
                        </td>
                    `;
                    tablaUsuarios.appendChild(row);
                });

                // Agregar eventos a los botones de eliminar
                document.querySelectorAll(".btn-eliminar").forEach(boton => {
                    boton.addEventListener("click", eliminarUsuario);
                });
            })
            .catch(error => console.error("Error al cargar los usuarios:", error));
    }

    // Función para eliminar un usuario
    function eliminarUsuario(e) {
        const userId = e.target.getAttribute("data-id");

        Swal.fire({
            title: '¿Estás seguro?',
            text: 'Esta acción eliminará al usuario de forma permanente.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`./backend/controllers/UserController.php?action=delete&id=${userId}`, {
                    method: "DELETE"
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Error al eliminar el usuario");
                    }
                    Swal.fire('Eliminado', 'El usuario ha sido eliminado correctamente.', 'success');
                    cargarUsuarios(); // Recargar la lista de usuarios
                })
                .catch(error => {
                    console.error("Error al eliminar el usuario:", error);
                    Swal.fire('Error', 'No se pudo eliminar el usuario.', 'error');
                });
            }
        });
    }

    // Manejar el envío del formulario para agregar un nuevo usuario
    formAgregarUsuario.addEventListener("submit", function(e) {
        e.preventDefault();

        const formData = new FormData(formAgregarUsuario);

        fetch("./backend/controllers/UserController.php?action=create", {
            method: "POST",
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Error al agregar el usuario");
            }
            formAgregarUsuario.reset(); // Limpiar el formulario
            Swal.fire('Agregado', 'El usuario ha sido agregado correctamente.', 'success');
            cargarUsuarios(); // Recargar la lista de usuarios
        })
        .catch(error => {
            console.error("Error al agregar el usuario:", error);
            Swal.fire('Error', 'No se pudo agregar el usuario.', 'error');
        });
    });

    // Cargar los usuarios al cargar la página
    cargarUsuarios();
});
