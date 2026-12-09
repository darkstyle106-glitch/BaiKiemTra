<?php
class ProductController
{
    public function __construct(
        private Product $productModel,
        private Category $categoryModel
    ) {}

    public function index(): void
    {
        $categories = $this->categoryModel->all();
        $categoryId = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
        if (!$categoryId || $categoryId < 1) $categoryId = null;

        $products = $this->productModel->all($categoryId);
        $selectedCategory = $categoryId;
        require __DIR__ . '/../views/products/index.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php'); exit;
        }

        $name = trim($_POST['name'] ?? '');
        $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
        $categories = $this->categoryModel->all();
        $validCategoryIds = array_map(fn($c) => (int)$c['id'], $categories);

        if ($name === '' || mb_strlen($name) > 150 || $price === false || $price < 0
            || $quantity === false || $quantity < 0
            || $categoryId === false || !in_array((int)$categoryId, $validCategoryIds, true)) {
            $_SESSION['error'] = 'Vui lòng nhập dữ liệu hợp lệ cho tất cả trường.';
            header('Location: index.php'); exit;
        }

        $this->productModel->create($name, (float)$price, (int)$quantity, (int)$categoryId);
        $_SESSION['success'] = 'Đã thêm sản phẩm thành công.';
        header('Location: index.php'); exit;
    }

    public function destroy(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
            if ($id && $id > 0) {
                $this->productModel->delete((int)$id);
                $_SESSION['success'] = 'Đã xóa sản phẩm (nếu sản phẩm tồn tại).';
            }
        }
        header('Location: index.php'); exit;
    }
}
