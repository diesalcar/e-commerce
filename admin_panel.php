<?php
session_start();

// Verificar si el usuario tiene sesión iniciada y es admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: index.html');
    exit();
}
?>
