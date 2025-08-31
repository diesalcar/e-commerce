<?php
require_once '../config/database.php';

class RegisterController {
    private $pdo;

    // Constructor para inicializar la conexión a la base de datos
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Registrar un nuevo usuario
    public function register($email, $password, $nombre, $direccion, $rol) {
        // Hashear la contraseña
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // Insertar el nuevo usuario en la base de datos
        $sql = "INSERT INTO usuarios (email, password_hash, nombre, direccion, rol) VALUES (:email, :password_hash, :nombre, :direccion, :rol)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'email' => $email,
            'password_hash' => $passwordHash,
            'nombre' => $nombre,
            'direccion' => $direccion,
            'rol' => $rol
        ]);

        // Iniciar sesión para el nuevo usuario
        session_start();
        $_SESSION['user_id'] = $this->pdo->lastInsertId();
        $_SESSION['user_name'] = $nombre;
        $_SESSION['user_role'] = $rol;
    }
}

// Manejar la solicitud POST para registrar un usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $rol = $_POST['rol'];

    $controller = new RegisterController($pdo);
    $controller->register($email, $password, $nombre, $direccion, $rol);

    // Redirigir al inicio después del registro
    header('Location: ../../index.html');
}
?>
