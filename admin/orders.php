<?php
require_once 'includes/auth.php';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Filter parameters
$status = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Build main orders query
$query = "SELECT o.*, u.email, u.name AS customer_name 
          FROM orders o 
          JOIN users u ON o.user_id = u.id 
          WHERE 1=1";
$params = [];

if (!empty($status)) {
    $query .= " AND o.status = ?";
    $params[] = $status;
}

if (!empty($search)) {
    $query .= " AND (o.id = ? OR u.email LIKE ? OR u.name LIKE ?)";
    $params[] = $search;
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY o.created_at DESC";

// Get orders
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Function to get products for each order
function getOrderProducts($orderId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT oi.*, p.name, p.image_path as image, p.price as product_price
        FROM order_items oi
        LEFT JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$orderId]);
    return $stmt->fetchAll();
}

// Helper function to get correct image URL
function getProductImageUrl($imagePath) {
    if (empty($imagePath)) return null;
    return '../' . ltrim($imagePath, '/');
}
?>

<div class="admin-content">
    <h2>Order Management</h2>
    
    <div class="card">
        <div class="filters">
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <label>Status:</label>
                    <select name="status" onchange="this.form.submit()">
                        <option value="">All Orders</option>
                        <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="processing" <?= $status === 'processing' ? 'selected' : '' ?>>Processing</option>
                        <option value="shipped" <?= $status === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                        <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Search:</label>
                    <input type="text" name="search" placeholder="Order ID or Customer" 
                           value="<?= htmlspecialchars($search ?? '') ?>">
                    <button type="submit" class="btn btn-sm">Search</button>
                    <?php if ($status || $search): ?>
                        <a href="orders.php" class="btn btn-sm btn-secondary">Clear</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Products</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No orders found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): 
                            $products = getOrderProducts($order['id']);
                        ?>
                        <tr>
                            <td>#<?= htmlspecialchars($order['id'] ?? '') ?></td>
                            <td>
                                <?= htmlspecialchars($order['customer_name'] ?? '') ?><br>
                                <small><?= htmlspecialchars($order['email'] ?? '') ?></small>
                            </td>
                            <td>
                                <div class="order-products">
                                    <?php foreach ($products as $product): ?>
                                        <div class="product-item">
                                            <?php if (!empty($product['image'])): ?>
                                                <img src="<?= htmlspecialchars(getProductImageUrl($product['image'])) ?>" 
                                                     alt="<?= htmlspecialchars($product['name'] ?? 'Product') ?>" 
                                                     width="50"
                                                     onerror="this.style.display='none'">
                                            <?php endif; ?>
                                            <span>
                                                <?= htmlspecialchars($product['name'] ?? 'Unknown Product') ?> 
                                                (Qty: <?= $product['quantity'] ?? 1 ?>)
                                                <br>
                                                <small>
                                                    Rs<?= number_format($product['product_price'] ?? $product['price'] ?? 0, 2) ?> each
                                                </small>
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td><?= date('M j, Y', strtotime($order['created_at'] ?? 'now')) ?></td>
                            <td>Rs<?= number_format($order['total'] ?? 0, 2) ?></td>
                            <td>
                                <form method="POST" action="update_order_status.php" class="status-form">
                                    <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id'] ?? '') ?>">
                                    <select name="status" class="status-select" 
                                            data-order-id="<?= htmlspecialchars($order['id'] ?? '') ?>">
                                        <?php 
                                        $statuses = [
                                            'pending' => 'Pending',
                                            'processing' => 'Processing',
                                            'shipped' => 'Shipped',
                                            'completed' => 'Completed',
                                            'cancelled' => 'Cancelled'
                                        ];
                                        foreach ($statuses as $value => $label): ?>
                                            <option value="<?= htmlspecialchars($value) ?>" 
                                                <?= ($order['status'] ?? '') === $value ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($label) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.order-products {
    max-height: 200px;
    overflow-y: auto;
    padding: 5px;
}
.product-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 5px 0;
    border-bottom: 1px solid #eee;
}
.product-item img {
    border-radius: 4px;
    max-height: 50px;
    object-fit: contain;
}
.product-item:last-child {
    border-bottom: none;
}
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px;
    border-radius: 5px;
    color: white;
    z-index: 1000;
    opacity: 0;
    transition: opacity 0.3s ease-in-out;
}
.notification.show {
    opacity: 1;
}
.notification.success {
    background-color: #28a745;
}
.notification.error {
    background-color: #dc3545;
}
.status-select {
    padding: 5px 10px;
    border-radius: 4px;
    border: 1px solid #ddd;
    cursor: pointer;
    transition: all 0.2s;
}
.status-select:focus {
    outline: none;
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}
</style>

<script>
document.querySelectorAll('.status-select').forEach(select => {
    // Store initial value
    select.dataset.initialValue = select.value;
    
    select.addEventListener('change', async function() {
        const orderId = this.dataset.orderId;
        const newStatus = this.value;
        const previousValue = this.dataset.initialValue;
        
        // Show loading state
        this.disabled = true;
        
        try {
            const response = await fetch('update_order_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `order_id=${orderId}&status=${newStatus}`
            });
            
            const data = await response.json();
            
            if (data.success) {
                showNotification('Status updated successfully', 'success');
                // Update initial value to the new successful value
                this.dataset.initialValue = newStatus;
            } else {
                throw new Error(data.error || 'Status update failed');
            }
        } catch (error) {
            console.error('Update error:', error);
            showNotification(`Error: ${error.message}`, 'error');
            // Revert to previous value
            this.value = previousValue;
        } finally {
            // Reset loading state
            this.disabled = false;
        }
    });
});
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => notification.classList.add('show'), 10);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Initialize all select elements with their initial values
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.status-select').forEach(select => {
        select.dataset.initialValue = select.value;
    });
});
</script>

<?php
require_once 'includes/footer.php';
?>