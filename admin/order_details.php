<?php
require_once 'includes/auth.php';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}
// Show flash messages if they exist
if (isset($_SESSION['flash_message'])) {
    echo '<div class="notification success">' . htmlspecialchars($_SESSION['flash_message']) . '</div>';
    unset($_SESSION['flash_message']);
}
if (isset($_SESSION['flash_error'])) {
    echo '<div class="notification error">' . htmlspecialchars($_SESSION['flash_error']) . '</div>';
    unset($_SESSION['flash_error']);
}

$orderId = (int)$_GET['id'];

// Get order details
$stmt = $pdo->prepare("SELECT o.*, u.name, u.email, u.phone, u.address 
                      FROM orders o 
                      JOIN users u ON o.user_id = u.id 
                      WHERE o.id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: orders.php");
    exit;
}

// Get order items
$stmt = $pdo->prepare("SELECT oi.*, p.name, p.image_path 
                       FROM order_items oi 
                       JOIN products p ON oi.product_id = p.id 
                       WHERE oi.order_id = ?");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();
?>

<div class="admin-content">
    <h2>Order Details #<?= $order['id'] ?></h2>
    
    <div class="order-details-container">
        <div class="card">
            <h3>Order Information</h3>
            <div class="order-info">
                <div>
                    <strong>Order Date:</strong>
                    <?= date('F j, Y \a\t g:i a', strtotime($order['created_at'])) ?>
                </div>
                <div>
                    <strong>Status:</strong>
                    <span class="status-badge <?= $order['status'] ?>">
                        <?= ucfirst($order['status']) ?>
                    </span>
                </div>
                <div>
                    <strong>Total Amount:</strong>
                    Rs<?= number_format($order['total'], 2) ?>
                </div>
            </div>
            
            <form method="POST" action="update_order_status.php" class="status-update-form">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <div class="form-group">
                    <label>Update Status:</label>
                    <select name="status" class="status-select">
                        <?php 
                        $statuses = [
                            'pending' => 'Pending',
                            'processing' => 'Processing',
                            'shipped' => 'Shipped',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled'
                        ];
                        foreach ($statuses as $value => $label): ?>
                            <option value="<?= $value ?>" 
                                <?= $order['status'] === $value ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                </div>
            </form>
        </div>
        
        <div class="card">
            <h3>Customer Information</h3>
            <div class="customer-info">
                <div><strong>Name:</strong> <?= htmlspecialchars($order['name']) ?></div>
                <div><strong>Email:</strong> <?= $order['email'] ?></div>
                <div><strong>Phone:</strong> <?= $order['phone'] ?? 'N/A' ?></div>
                <div>
                    <strong>Address:</strong>
                    <address><?= nl2br(htmlspecialchars($order['address'] ?? 'Not provided')) ?></address>
                </div>
            </div>
        </div>
        
        <div class="card order-items-card">
            <h3>Order Items</h3>
            <div class="table-responsive">
                <table class="order-items-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <div class="product-info">
                                    <?php if ($item['image_path']): ?>
                                        <img src="/<?= $item['image_path'] ?>" height="50">
                                    <?php endif; ?>
                                    <span><?= htmlspecialchars($item['name']) ?></span>
                                </div>
                            </td>
                            <td>Rs<?= number_format($item['price'], 2) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>Rs<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="total-row">
                            <td colspan="3"><strong>Subtotal:</strong></td>
                            <td>Rs<?= number_format($order['total'], 2) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="action-buttons">
        <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
        <a href="#" class="btn btn-primary">Print Invoice</a>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>