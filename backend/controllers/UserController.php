<?php
require_once '../models/User.php';

class UserController {
    private $userModel;

    // Constructor para inicializar el modelo de usuario
    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }

    // Obtener todos los usuarios
    public function getAllUsers() {
        $users = $this->userModel->getAllUsers();
        header('Content-Type: application/json');
        echo json_encode($users);
    }

    // Crear un nuevo usuario
    public function createUser($data) {
        if (!empty($data['nombre']) && !empty($data['email']) && !empty($data['password']) && !empty($data['rol'])) {
            $this->userModel->createUser($data);
            http_response_code(201);
            echo json_encode(['message' => 'Usuario creado correctamente']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Datos incompletos para crear el usuario']);
        }
    }

    // Eliminar un usuario por ID
    public function deleteUser($id) {
        if ($this->userModel->deleteUser($id)) {
            http_response_code(204);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'No se pudo eliminar el usuario']);
        }
    }
}

$controller = new UserController($pdo);

// Manejar las solicitudes HTTP
$action = $_GET['action'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'getAll') {
    $controller->getAllUsers();
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'create') {
    $controller->createUser($_POST);
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $action === 'delete') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $controller->deleteUser($id);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'ID de usuario no proporcionado']);
    }
}
?>
