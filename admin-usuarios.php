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
    <title>Gestión de Usuarios - GreenVolt</title>
<!-- Importar estilos -->
    <!-- Importar estilos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="./css/main.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Encabezado de la página -->
        <header>
            <h1>Gestión de Usuarios</h1>
            <nav>
                <ul>
                    <li><a href="./admin.php"><i class="bi bi-arrow-left-circle"></i> Volver al Panel</a></li>
                </ul>
            </nav>
        </header>
        <!-- Contenido principal -->
        <main>
            <h2>Usuarios Registrados</h2>
            <!-- Tabla para mostrar los usuarios registrados -->
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-usuarios">
                    <!-- Se llenará dinámicamente con JS -->
                </tbody>
            </table>
            <h2>Agregar Usuario</h2>
            <!-- Botón para mostrar/ocultar el formulario -->
            <button id="toggle-form-agregar-usuario" class="btn-agregar">Mostrar/Ocultar Formulario</button>
            <!-- Aplicar clases y estructura para estilizar el formulario -->
            <form id="form-agregar-usuario" class="form-wrapper" style="display: none;">
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                <div class="form-group">
                    <label for="email">Correo Electrónico:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="direccion">Dirección:</label>
                    <textarea id="direccion" name="direccion" required></textarea>
                </div>
                <div class="form-group">
                    <label for="rol">Rol:</label>
                    <select id="rol" name="rol" required>
                        <option value="user">Usuario</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>
                <!-- Botón para enviar el formulario -->
                <button type="submit" class="btn-agregar">Agregar Usuario</button>
            </form>
        </main>
    </div>
    <!-- Importar scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="./js/admin-usuarios.js"></script>
    <!-- Agregar script para manejar el comportamiento del desplegable -->
    <script>
        document.getElementById("toggle-form-agregar-usuario").addEventListener("click", function () {
            const form = document.getElementById("form-agregar-usuario");
            form.style.display = form.style.display === "none" ? "block" : "none";
        });

        // Validar el formulario antes de enviarlo
        document.getElementById("form-agregar-usuario").addEventListener("submit", function (event) {
            const email = document.getElementById("email").value;
            const password = document.getElementById("password").value;
            const nombre = document.getElementById("nombre").value;
            const direccion = document.getElementById("direccion").value;

            // Validar formato de correo electrónico
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                event.preventDefault();
                Swal.fire("Error", "Por favor, ingresa un correo electrónico válido.", "error");
                return;
            }

            // Validar longitud de la contraseña
            if (password.length < 8) {
                event.preventDefault();
                Swal.fire("Error", "La contraseña debe tener al menos 8 caracteres.", "error");
                return;
            }

            // Prevenir inyección de HTML o SQL en nombre y dirección
            const sanitizeInput = (input) => input.replace(/[<>/'";]/g, "");
            if (nombre !== sanitizeInput(nombre) || direccion !== sanitizeInput(direccion)) {
                event.preventDefault();
                Swal.fire("Error", "Los campos no deben contener caracteres especiales.", "error");
                return;
            }
        });
    </script>
</body>
</html>