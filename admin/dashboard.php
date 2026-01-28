<?php
require_once 'includes/auth.php';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="stats-container">
    <?php
    // Updated stats definitions to match your table structure
    $stats = [
        [
            'title' => 'Total Products',
            'query' => "SELECT COUNT(*) FROM products",
            'icon' => 'box'
        ],
        [
            'title' => 'Pending Orders',
            'query' => "SELECT COUNT(*) FROM orders WHERE status = 'pending'",
            'icon' => 'shopping-cart',
            'alert' => true
        ],
        [
            'title' => 'Completed Orders',
            'query' => "SELECT COUNT(*) FROM orders WHERE status = 'completed'",
            'icon' => 'check-circle'
        ],
        [
            'title' => 'Total Users',
            'query' => "SELECT COUNT(*) FROM users",
            'icon' => 'users'
        ]
    ];

    // Display each stat card
    foreach ($stats as $stat) {
        try {
            $stmt = $pdo->prepare($stat['query']);
            $stmt->execute();
            $count = $stmt->fetchColumn();
            
            $alertClass = isset($stat['alert']) && $count > 0 ? 'alert' : '';
            ?>
            <div class="stat-card <?= $alertClass ?>">
                <div class="stat-icon">
                    <i class="fas fa-<?= $stat['icon'] ?>"></i>
                </div>
                <div class="stat-content">
                    <h3><?= htmlspecialchars($stat['title']) ?></h3>
                    <p class="stat-value"><?= $count ?></p>
                </div>
            </div>
            <?php
        } catch (PDOException $e) {
            error_log("Dashboard stat error: " . $e->getMessage());
            ?>
            <div class="stat-card error">
                <h3><?= htmlspecialchars($stat['title']) ?></h3>
                <p class="stat-value">N/A</p>
                <p class="stat-error">Error: <?= $e->getMessage() ?></p>
            </div>
            <?php
        }
    }
    ?>
</div>

<!-- Recent Activity Section -->
<div class="recent-activity">
    <h3>Recent Orders</h3>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $stmt = $pdo->query("
                        SELECT 
                            id as order_id, 
                            customer_name as customer, 
                            created_at, 
                            total as total_amount, 
                            status 
                        FROM orders 
                        ORDER BY created_at DESC
                        LIMIT 5
                    ");
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $statusClass = strtolower($row['status']);
                            ?>
                            <tr>
                                <td>#<?= htmlspecialchars($row['order_id']) ?></td>
                                <td><?= htmlspecialchars($row['customer']) ?></td>
                                <td><?= date('M j, Y', strtotime($row['created_at'])) ?></td>
                                <td>$<?= number_format($row['total_amount'], 2) ?></td>
                                <td><span class="status-badge <?= $statusClass ?>"><?= $row['status'] ?></span></td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="5">No recent orders found</td>
                        </tr>
                        <?php
                    }
                } catch (PDOException $e) {
                    error_log("Recent orders error: " . $e->getMessage());
                    ?>
                    <tr>
                        <td colspan="5" class="error-message">Error: <?= $e->getMessage() ?></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>