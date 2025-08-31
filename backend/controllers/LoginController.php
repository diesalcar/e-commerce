<?php
require_once '../config/database.php';

class LoginController {
    private $pdo;

    // Constructor para inicializar la conexión a la base de datos
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Método para manejar el inicio de sesión
    public function login($email, $password) {
        // Consultar el usuario en la base de datos por correo electrónico
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        // Verificar si el usuario existe y la contraseña es válida
        if ($user && password_verify($password, $user['password_hash'])) {
            // Iniciar sesión y almacenar datos del usuario en la sesión
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre'];
            $_SESSION['user_role'] = $user['rol'];

            // Configurar cookies para mantener la sesión
            setcookie('user_id', $user['id'], time() + (86400 * 30), "/");
            setcookie('user_role', $user['rol'], time() + (86400 * 30), "/");

            return true;
        }
        return false;
    }
}

// Manejar la solicitud POST para iniciar sesión
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $controller = new LoginController($pdo);
    if ($controller->login($email, $password)) {
        // Redirigir al inicio si el inicio de sesión es exitoso
        header('Location: ../../index.html');
        exit();
    } else {
        // Redirigir al formulario de inicio de sesión con un mensaje de error
        header('Location: ../../login.html?error=1');
        exit();
    }
}
?>
