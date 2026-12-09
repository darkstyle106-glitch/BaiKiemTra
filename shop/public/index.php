<?php
session_start();

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/models/Category.php';
require_once __DIR__ . '/../app/models/Product.php';
require_once __DIR__ . '/../app/controllers/ProductController.php';

try {
    $database = new Database();
    $db = $database->connect();

    $productModel = new Product($db);
    $categoryModel = new Category($db);
    $controller = new ProductController($productModel, $categoryModel);

    $action = $_GET['action'] ?? 'index';
    switch ($action) {
        case 'store':
            $controller->store();
            break;
        case 'delete':
            $controller->destroy();
            break;
        case 'index':
        default:
            $controller->index();
            break;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo '<h2>Lỗi kết nối cơ sở dữ liệu</h2>';
    echo '<p>Kiểm tra MySQL đang chạy và thông tin trong app/config/database.php.</p>';
}
