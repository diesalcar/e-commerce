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
    <title>Gestión de Pedidos - GreenVolt</title>
    <!-- Importar estilos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="./css/main.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Encabezado de la página -->
        <header>
            <h1>Gestión de Pedidos</h1>
            <nav>
                <ul>
                    <!-- Enlace para volver al panel de administración -->
                    <li><a href="./admin.php"><i class="bi bi-arrow-left-circle"></i> Volver al Panel</a></li>
                </ul>
            </nav>
        </header>
        <!-- Contenido principal -->
        <main>
            <h2>Pedidos Realizados</h2>
            <!-- Tabla para mostrar los pedidos realizados -->
            <table>
                <thead>
                    <tr>
                        <th>ID Pedido</th>
                        <th>Usuario</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-pedidos">
                    <!-- Se llenará dinámicamente con JS -->
                </tbody>
            </table>
        </main>
    </div>
    <!-- Importar scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="./js/admin-pedidos.js"></script>
</body>
</html>
