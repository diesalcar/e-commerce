<?php
require_once '../models/Product.php';

class AdminInventoryController {
    private $productModel;

    // Constructor para inicializar el modelo de producto
    public function __construct($pdo) {
        $this->productModel = new Product($pdo);
    }

    // Obtener todos los productos para la gestión de inventario
    public function getAdminProducts() {
        $products = $this->productModel->getAllProducts();
        header('Content-Type: application/json');
        echo json_encode($products);
    }

    // Agregar un nuevo producto al inventario
    public function addProduct($data) {
        // Verificar si se proporcionó una imagen válida
        if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(['error' => 'Imagen no proporcionada o error al subir']);
            return;
        }

        // Crear el directorio de la categoría si no existe
        $category = $data['categoria'];
        $uploadDir = "../../images/$category/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Generar un nombre único para la imagen y moverla al directorio
        $fileName = uniqid() . '_' . basename($_FILES['imagen']['name']);
        $filePath = $uploadDir . $fileName;

        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $filePath)) {
            http_response_code(400);
            echo json_encode(['error' => 'Error al mover la imagen al directorio de destino']);
            return;
        }

        // Guardar la ruta de la imagen en los datos del producto
        $data['imagen'] = "$category/" . $fileName;

        // Agregar el producto a la base de datos
        if ($this->productModel->addProduct($data)) {
            http_response_code(201);
            echo json_encode(['message' => 'Producto agregado correctamente']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'No se pudo agregar el producto']);
        }
    }

    // Actualizar un producto existente en el inventario
    public function updateProduct($id, $data) {
        if ($this->productModel->updateProduct($id, $data)) {
            http_response_code(200);
            echo json_encode(['message' => 'Producto actualizado correctamente']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'No se pudo actualizar el producto']);
        }
    }

    // Eliminar un producto del inventario
    public function deleteProduct($id) {
        if ($this->productModel->deleteProduct($id)) {
            http_response_code(204);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'No se pudo eliminar el producto']);
        }
    }
}

// Crear una instancia del controlador y manejar las solicitudes HTTP
$controller = new AdminInventoryController($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $_GET['action'] === 'getAdminProducts') {
    $controller->getAdminProducts();
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $_GET['action'] === 'add') {
    $data = $_POST;
    if (!empty($data['nombre']) && !empty($data['precio']) && !empty($data['categoria']) && !empty($data['stock'])) {
        $controller->addProduct($data);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Datos incompletos para agregar el producto']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $_GET['action'] === 'update') {
    $id = $_POST['id'] ?? null;
    $data = $_POST;
    if ($id) {
        $controller->updateProduct($id, $data);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'ID de producto no proporcionado']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $_GET['action'] === 'delete') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $controller->deleteProduct($id);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'ID de producto no proporcionado']);
    }
}
?>
