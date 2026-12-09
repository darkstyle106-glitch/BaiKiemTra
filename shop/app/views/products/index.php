<?php
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Quản lý sản phẩm</h1>
            <p class="text-secondary mb-0">Danh sách sản phẩm theo danh mục</p>
        </div>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">Thêm sản phẩm mới</div>
        <div class="card-body">
            <form action="index.php?action=store" method="POST" class="row g-3">
                <div class="col-md-4">
                    <label for="name" class="form-label">Tên sản phẩm</label>
                    <input class="form-control" id="name" name="name" maxlength="150" required>
                </div>
                <div class="col-md-2">
                    <label for="price" class="form-label">Giá (VNĐ)</label>
                    <input class="form-control" id="price" name="price" type="number" min="0" step="0.01" required>
                </div>
                <div class="col-md-2">
                    <label for="quantity" class="form-label">Số lượng</label>
                    <input class="form-control" id="quantity" name="quantity" type="number" min="0" step="1" required>
                </div>
                <div class="col-md-3">
                    <label for="category_id" class="form-label">Danh mục</label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <option value="">-- Chọn danh mục --</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category['id']) ?>"><?= e($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button class="btn btn-primary w-100" type="submit">Thêm</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="fw-semibold">Danh sách sản phẩm</span>
            <form action="index.php" method="GET" class="d-flex gap-2">
                <select name="category_id" class="form-select form-select-sm" aria-label="Lọc danh mục">
                    <option value="">Tất cả danh mục</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= e($category['id']) ?>"
                            <?= $selectedCategory === (int)$category['id'] ? 'selected' : '' ?>>
                            <?= e($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-sm btn-outline-primary" type="submit">Lọc</button>
                <a class="btn btn-sm btn-outline-secondary" href="index.php">Đặt lại</a>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                <tr>
                    <th>ID</th><th>Tên sản phẩm</th><th>Danh mục</th>
                    <th class="text-end">Giá</th><th class="text-center">Số lượng</th><th>Thao tác</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!$products): ?>
                    <tr><td colspan="6" class="text-center text-secondary py-4">Không có sản phẩm.</td></tr>
                <?php else: foreach ($products as $product): ?>
                    <tr>
                        <td><?= e($product['id']) ?></td>
                        <td><?= e($product['name']) ?></td>
                        <td><span class="badge text-bg-info"><?= e($product['category_name']) ?></span></td>
                        <td class="text-end"><?= number_format((float)$product['price'], 0, ',', '.') ?> đ</td>
                        <td class="text-center"><?= e($product['quantity']) ?></td>
                        <td>
                            <form action="index.php?action=delete" method="POST"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                <input type="hidden" name="id" value="<?= e($product['id']) ?>">
                                <button class="btn btn-sm btn-danger" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <p class="text-secondary small mt-3">Bài thực hành PHP MVC – PDO – Bootstrap</p>
</div>
</body>
</html>
