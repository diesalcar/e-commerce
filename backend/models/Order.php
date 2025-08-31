<?php
require_once '../config/database.php';

class Order {
    private $pdo;

    // Constructor para inicializar la conexión a la base de datos
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Crear un nuevo pedido
    public function createOrder($usuario_id, $total, $estado, $productos) {
        try {
            $this->pdo->beginTransaction();

            // Insertar el pedido en la tabla "pedidos"
            $sql = "INSERT INTO pedidos (usuario_id, total, estado) VALUES (:usuario_id, :total, :estado)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'usuario_id' => $usuario_id,
                'total' => $total,
                'estado' => $estado
            ]);
            $orderId = $this->pdo->lastInsertId();

            // Insertar los productos asociados al pedido
            foreach ($productos as $producto) {
                $sql = "INSERT INTO pedido_productos (pedido_id, producto_id, cantidad, precio) VALUES (:pedido_id, :producto_id, :cantidad, :precio)";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([
                    'pedido_id' => $orderId,
                    'producto_id' => $producto['id'],
                    'cantidad' => $producto['cantidad'],
                    'precio' => $producto['precio']
                ]);
            }

            $this->pdo->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Error al crear el pedido: " . $e->getMessage());
            return false;
        }
    }

    // Obtener todos los pedidos realizados
    public function getAllOrders() {
        $sql = "SELECT p.id, u.nombre AS usuario, p.total, p.estado 
                FROM pedidos p 
                JOIN usuarios u ON p.usuario_id = u.id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Obtener los productos asociados a un pedido
    public function getOrderProducts($orderId) {
        $sql = "SELECT producto_id, cantidad FROM pedido_productos WHERE pedido_id = :order_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['order_id' => $orderId]);
        return $stmt->fetchAll();
    }

    // Eliminar un pedido y sus productos asociados
    public function deleteOrder($id) {
        // Eliminar los productos asociados al pedido
        $sql = "DELETE FROM pedido_productos WHERE pedido_id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        // Eliminar el pedido
        $sql = "DELETE FROM pedidos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
?>
