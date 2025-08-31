<?php
require_once '../config/database.php';

class Product {
    private $pdo;

    // Constructor para inicializar la conexión a la base de datos
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Obtener todos los productos con sus detalles
    public function getAllProducts() {
        $sql = "SELECT id, nombre AS titulo, descripcion, precio, categoria, CONCAT('images/', imagen) AS imagen, stock FROM productos";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(); // Retorna todos los productos como un arreglo
    }

    // Eliminar un producto por su ID
    public function deleteProduct($id) {
        $sql = "DELETE FROM productos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]); // Retorna true si la eliminación fue exitosa
    }

    // Actualizar los detalles de un producto existente
    public function updateProduct($id, $data) {
        $sql = "UPDATE productos SET nombre = :nombre, descripcion = :descripcion, precio = :precio, categoria = :categoria, stock = :stock WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'precio' => $data['precio'],
            'categoria' => $data['categoria'],
            'stock' => $data['stock']
        ]); // Retorna true si la actualización fue exitosa
    }

    // Agregar un nuevo producto a la base de datos
    public function addProduct($data) {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, categoria, imagen, stock) 
                VALUES (:nombre, :descripcion, :precio, :categoria, :imagen, :stock)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'precio' => $data['precio'],
            'categoria' => $data['categoria'],
            'imagen' => $data['imagen'],
            'stock' => $data['stock']
        ]); // Retorna true si la inserción fue exitosa
    }
}
?>
