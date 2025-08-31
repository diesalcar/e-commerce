<?php
// Iniciar la sesión para poder destruirla
session_start();

// Eliminar todas las variables de sesión
session_unset();

// Destruir la sesión
session_destroy();

// Eliminar cookies relacionadas con el usuario
setcookie('user_id', '', time() - 3600, "/");
setcookie('user_role', '', time() - 3600, "/");

// Redirigir al usuario a la página principal
header('Location: ../../index.html');
exit();
?>
