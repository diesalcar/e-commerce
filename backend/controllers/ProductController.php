<?php
require_once '../models/Product.php';

class ProductController {
    private $productModel;

    // Constructor para inicializar el modelo de producto
    public function __construct($pdo) {
        $this->productModel = new Product($pdo);
    }

    // Obtener todos los productos
    public function getProducts() {
        $products = $this->productModel->getAllProducts();
        header('Content-Type: application/json');
        echo json_encode($products);
    }
}

// Crear una instancia del controlador y obtener los productos
$controller = new ProductController($pdo);
$controller->getProducts();
?>
