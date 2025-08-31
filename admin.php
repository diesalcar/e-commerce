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
    <title>Panel de Administración - GreenVolt</title>
    <!-- Importar estilos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="./css/main.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Encabezado del panel de administración -->
        <header>
            <h1>Panel de Administración</h1>
            <nav>
                <ul>
                    <!-- Enlaces a las secciones del panel -->
                    <li><a href="./admin-inventario.php"><i class="bi bi-box-seam"></i> Inventario</a></li>
                    <li><a href="./admin-pedidos.php"><i class="bi bi-truck"></i> Pedidos</a></li>
                    <li><a href="./admin-usuarios.php"><i class="bi bi-people"></i> Usuarios</a></li>
                    <li><a href="./index.html" class="boton-tienda"><i class="bi bi-shop"></i> Volver a la tienda</a></li>
                </ul>
            </nav>
        </header>
        <!-- Contenido principal -->
        <main>
            <h2>Bienvenido al Panel de Administración</h2>
            <p>Seleccione una opción del menú para comenzar.</p>
        </main>
    </div>
</body>
</html>