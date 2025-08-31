<?php
require_once '../config/database.php';

class User {
    private $pdo;

    // Constructor para inicializar la conexión a la base de datos
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Obtener todos los usuarios registrados
    public function getAllUsers() {
        $sql = "SELECT id, nombre, email, rol FROM usuarios";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Crear un nuevo usuario
    public function createUser($data) {
        $sql = "INSERT INTO usuarios (nombre, email, password_hash, direccion, rol) VALUES (:nombre, :email, :password_hash, :direccion, :rol)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nombre' => $data['nombre'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT), // Hashear la contraseña
            'direccion' => $data['direccion'],
            'rol' => $data['rol']
        ]);
    }

    // Eliminar un usuario por ID
    public function deleteUser($id) {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
?>
