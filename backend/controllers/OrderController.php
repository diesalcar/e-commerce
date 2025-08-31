<?php
require_once '../config/database.php';
require_once '../models/Order.php';

class OrderController {
    private $orderModel;
    private $pdo;

    // Constructor para inicializar el modelo de pedido y la conexión a la base de datos
    public function __construct($pdo) {
        $this->orderModel = new Order($pdo);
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

                // Actualizar el stock del producto
                $sql = "UPDATE productos SET stock = stock - :cantidad WHERE id = :producto_id AND stock >= :cantidad";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([
                    'cantidad' => $producto['cantidad'],
                    'producto_id' => $producto['id']
                ]);

                // Verificar si el stock es insuficiente
                if ($stmt->rowCount() === 0) {
                    throw new Exception("Stock insuficiente para el producto ID: " . $producto['id']);
                }
            }

            $this->pdo->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Error al crear el pedido: " . $e->getMessage());
            return false;
        }
    }

    // Obtener todos los pedidos
    public function getAllOrders() {
        $orders = $this->orderModel->getAllOrders();
        header('Content-Type: application/json');
        echo json_encode($orders);
    }

    // Eliminar un pedido y restaurar el stock de los productos
    public function deleteOrder($id) {
        try {
            // Obtener los productos asociados al pedido
            $productos = $this->orderModel->getOrderProducts($id);

            // Restaurar el stock de cada producto
            foreach ($productos as $producto) {
                $sql = "UPDATE productos SET stock = stock + :cantidad WHERE id = :producto_id";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([
                    'cantidad' => $producto['cantidad'],
                    'producto_id' => $producto['producto_id']
                ]);
            }

            // Eliminar el pedido
            if ($this->orderModel->deleteOrder($id)) {
                http_response_code(204);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'No se pudo eliminar el pedido']);
            }
        } catch (Exception $e) {
            error_log("Error al eliminar el pedido: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error interno al eliminar el pedido']);
        }
    }
}

// Crear una instancia del controlador y manejar las solicitudes HTTP
$controller = new OrderController($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    // Verificar si el usuario ha iniciado sesión
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'No has iniciado sesión']);
        exit();
    }

    $usuario_id = $_SESSION['user_id'];
    $data = json_decode(file_get_contents('php://input'), true);

    // Validar los datos del pedido
    if (!isset($data['total'], $data['productos'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Datos incompletos para crear el pedido']);
        exit();
    }

    $total = $data['total'];
    $productos = $data['productos'];
    $estado = 'pendiente';

    // Crear el pedido
    $orderId = $controller->createOrder($usuario_id, $total, $estado, $productos);

    if ($orderId) {
        http_response_code(201);
        echo json_encode(['orderId' => $orderId]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error al crear el pedido']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && $_GET['action'] === 'getAll') {
    // Obtener todos los pedidos
    $controller->getAllOrders();
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $_GET['action'] === 'delete') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        // Eliminar el pedido
        $controller->deleteOrder($id);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'ID de pedido no proporcionado']);
    }
}
?>
