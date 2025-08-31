<?php
// Configuración de la conexión a la base de datos
$host = 'localhost';
$dbname = 'commerce';
$user = 'commerce_user';
$pass = 'TuPasswordSeguro123!';

try {
    // Crear una instancia de PDO para conectarse a la base de datos
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Activar excepciones en errores
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Configurar el modo de obtención predeterminado
        ]
    );
    error_log("Database connection successful"); // Registrar éxito en la conexión
} catch(PDOException $e) {
    // Manejar errores de conexión
    error_log("Database connection error: " . $e->getMessage());
    die("Error de conexión: " . $e->getMessage());
}
?>