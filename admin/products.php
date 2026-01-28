<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
$message = '';
$currentProduct = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['delete'])) {
            // Delete product
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$_POST['product_id']]);
            $message = '<div class="success">Product deleted successfully</div>';
        } else {
            // Validate input
            $name = trim($_POST['name']);
            $price = (float)$_POST['price'];
            $description = trim($_POST['description']);
            $category = trim($_POST['category']);
            
            if (empty($name) || $price <= 0 || empty($description) || empty($category)) {
                throw new Exception('All fields are required and price must be greater than 0');
            }
            
            // Handle image upload
            $imagePath = null;
            if (!empty($_FILES['image']['name'])) {
                $upload = uploadProductImage($_FILES['image']);
                if (isset($upload['error'])) {
                    $message = '<div class="alert alert-danger">Error: ' . $upload['error'] . '</div>';
                } else {
                    $imagePath = $upload['path'];
                }
            }

            if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
                // Update existing product
                if ($imagePath) {
                    $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, description=?, category=?, image_path=? WHERE id=?");
                    $stmt->execute([$name, $price, $description, $category, $imagePath, $_POST['product_id']]);
                } else {
                    $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, description=?, category=? WHERE id=?");
                    $stmt->execute([$name, $price, $description, $category, $_POST['product_id']]);
                }
                $message = '<div class="success">Product updated successfully</div>';
            } else {
                // Insert new product
                if (!$imagePath) {
                    throw new Exception('Product image is required');
                }
                
                $stmt = $pdo->prepare("INSERT INTO products (name, price, description, category, image_path) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$name, $price, $description, $category, $imagePath]);
                $message = '<div class="success">Product added successfully</div>';
            }
        }
    } catch (Exception $e) {
        $message = '<div class="error">Error: ' . $e->getMessage() . '</div>';
    }
}

// Handle edit request
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $currentProduct = $stmt->fetch();
}

// Get all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY name");
$products = $stmt->fetchAll();
?>

<div class="admin-content">
    <h2>Product Management</h2>
    
    <?= $message ?>
    
    <div class="card">
        <h3><?= $currentProduct ? 'Edit Product' : 'Add New Product' ?></h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="product_id" value="<?= $currentProduct['id'] ?? '' ?>">
            <input type="hidden" name="action" value="<?= $currentProduct ? 'update' : 'add' ?>">
            
            <div class="form-group">
                <label>Product Name*</label>
                <input type="text" name="name" value="<?= htmlspecialchars($currentProduct['name'] ?? '') ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Price (Rs)*</label>
                    <input type="number" step="0.01" min="0" name="price" 
                           value="<?= $currentProduct['price'] ?? '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Category*</label>
                    <select name="category" required>
                        <option value="">Select Category</option>
                        <option value="Hair ornament" <?= ($currentProduct['category'] ?? '') === 'Hair ornament' ? 'selected' : '' ?>>Hair ornament</option>
                        <option value="necklaces" <?= ($currentProduct['category'] ?? '') === 'necklaces' ? 'selected' : '' ?>>Necklaces</option>
                        <option value="earrings" <?= ($currentProduct['category'] ?? '') === 'earrings' ? 'selected' : '' ?>>Earrings</option>
                        <option value="bracelets" <?= ($currentProduct['category'] ?? '') === 'bracelets' ? 'selected' : '' ?>>Bracelets</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Description*</label>
                <textarea name="description" rows="4" required><?= 
                    htmlspecialchars($currentProduct['description'] ?? '') 
                ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Product Image*</label>
                <?php if ($currentProduct && !empty($currentProduct['image_path'])): ?>
                    <div class="current-image">
                        <img src="<?= htmlspecialchars($currentProduct['image_path']) ?>" 
                             alt="<?= htmlspecialchars($currentProduct['name']) ?>" height="100">
                        <span>Current Image</span>
                    </div>
                    <small>Upload new image to replace</small>
                <?php endif; ?>
                <input type="file" name="image" <?= !$currentProduct ? 'required' : '' ?> accept="image/*">
            </div>
            
            <button type="submit" class="btn btn-primary">
                <?= $currentProduct ? 'Update Product' : 'Add Product' ?>
            </button>
            
            <?php if ($currentProduct): ?>
                <a href="products.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
    
    <div class="card">
        <h3>Product List</h3>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= $product['id'] ?></td>
                        <td>
                            <?php if ($product['image_path']): ?>
                                <img src="<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" height="100">
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td>Rs<?= number_format($product['price'], 2) ?></td>
                        
                        <td><?= ucfirst($product['category']) ?></td>
                        <td class="actions">
                            <a href="products.php?edit=<?= $product['id'] ?>" class="btn btn-sm btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form method="POST" onsubmit="return confirm('Delete this product?')">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <button type="submit" name="delete" class="btn btn-sm btn-delete">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>