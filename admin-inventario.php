<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: index.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Inventario - GreenVolt</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="./css/main.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Encabezado de la página -->
        <header>
            <h1>Gestión de Inventario</h1>
            <nav>
                <ul>
                    <li><a href="./admin.php"><i class="bi bi-arrow-left-circle"></i> Volver al Panel</a></li>
                </ul>
            </nav>
        </header>
        <!-- Contenido principal -->
        <main>
            <h2>Productos en Inventario</h2>
            <!-- Botón para agregar un nuevo producto -->
            <button id="agregar-producto" class="btn-agregar">Agregar Producto</button>
            <!-- Tabla para mostrar los productos en inventario -->
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-inventario">
                    <!-- Se llenará dinámicamente con JS -->
                </tbody>
            </table>
        </main>
        <!-- Script para manejar la lógica de inventario -->
        <script src="./js/admin-inventario.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                // Manejar el evento de agregar producto
                document.getElementById("agregar-producto").addEventListener("click", function () {
                    Swal.fire({
                        title: 'Agregar Producto',
                        html: `
                            <input id="nombre" class="swal2-input" placeholder="Nombre">
                            <input id="descripcion" class="swal2-input" placeholder="Descripción">
                            <input id="precio" class="swal2-input" placeholder="Precio" type="number">
                            <select id="categoria" class="swal2-input">
                                <option value="paneles">Paneles</option>
                                <option value="inversores">Inversores</option>
                                <option value="baterias">Baterías</option>
                            </select>
                            <input id="stock" class="swal2-input" placeholder="Stock" type="number">
                            <input id="imagen" class="swal2-input" type="file" accept="image/*">
                        `,
                        focusConfirm: false,
                        showCancelButton: true,
                        preConfirm: () => {
                            const nombre = document.getElementById('nombre').value;
                            const descripcion = document.getElementById('descripcion').value;
                            const precio = document.getElementById('precio').value;
                            const categoria = document.getElementById('categoria').value;
                            const stock = document.getElementById('stock').value;
                            const imagen = document.getElementById('imagen').files[0];

                            if (!nombre || !precio || !categoria || !stock || !imagen) {
                                Swal.showValidationMessage('Por favor, completa todos los campos obligatorios.');
                                return false;
                            }

                            return { nombre, descripcion, precio, categoria, stock, imagen };
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const formData = new FormData();
                            formData.append('nombre', result.value.nombre);
                            formData.append('descripcion', result.value.descripcion);
                            formData.append('precio', result.value.precio);
                            formData.append('categoria', result.value.categoria);
                            formData.append('stock', result.value.stock);
                            formData.append('imagen', result.value.imagen);

                            fetch("./backend/controllers/AdminInventoryController.php?action=add", {
                                method: "POST",
                                body: formData
                            })
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error("Error al agregar el producto");
                                    }
                                    Swal.fire('Agregado', 'El producto ha sido agregado correctamente.', 'success');
                                    location.reload(); // Recargar inventario después de agregar
                                })
                                .catch(error => {
                                    console.error("Error al agregar el producto:", error);
                                    Swal.fire('Error', 'No se pudo agregar el producto.', 'error');
                                });
                        }
                    });
                });
            });
        </script>
    </div>
</body>
</html>