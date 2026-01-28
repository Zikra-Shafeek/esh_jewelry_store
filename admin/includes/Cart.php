<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

class Cart {
    private $pdo;
    
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        $this->initializeCart();
    }
    
    private function initializeCart(): void {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }
    
    public function addItem(int $productId, int $quantity = 1): int {
        $product = $this->getProduct($productId);
        
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = $this->createCartItem($product, $quantity);
        }
        
        return $this->getCount();
    }
    
    private function getProduct(int $productId): array {
        $stmt = $this->pdo->prepare("SELECT id, name, price, image_path FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if (!$product) {
            throw new RuntimeException("Product with ID $productId not found");
        }
        
        return $product;
    }
    
    private function createCartItem(array $product, int $quantity): array {
        return [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => (float)$product['price'],
            'image' => $product['image_path'],
            'quantity' => $quantity,
            'added_at' => time()
        ];
    }
    
    public function removeItem(int $productId): int {
        unset($_SESSION['cart'][$productId]);
        return $this->getCount();
    }
    
    public function updateQuantity(int $productId, int $quantity): int {
        if ($quantity <= 0) {
            return $this->removeItem($productId);
        }
        
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] = $quantity;
        }
        
        return $this->getCount();
    }
    
    public function getCount(): int {
        return array_sum(array_column($_SESSION['cart'], 'quantity'));
    }
    
    public function getItems(): array {
        return $_SESSION['cart'] ?? [];
    }
    
    public function getTotal(): float {
        return array_reduce($_SESSION['cart'] ?? [], function($total, $item) {
            return $total + ($item['price'] * $item['quantity']);
        }, 0);
    }
    
    public function clear(): void {
        $_SESSION['cart'] = [];
    }
    
    public function getItemCount(int $productId): int {
        return $_SESSION['cart'][$productId]['quantity'] ?? 0;
    }
    
    public function isEmpty(): bool {
        return empty($_SESSION['cart']);
    }
    
    public function checkout(int $userId): int {
        if ($this->isEmpty()) {
            throw new RuntimeException("Cannot checkout with empty cart");
        }
        
        $this->pdo->beginTransaction();
        
        try {
            // Create order
            $stmt = $this->pdo->prepare(
                "INSERT INTO orders (user_id, total, status) 
                 VALUES (?, ?, 'pending')"
            );
            $stmt->execute([$userId, $this->getTotal()]);
            $orderId = $this->pdo->lastInsertId();
            
            // Add order items
            $stmt = $this->pdo->prepare(
                "INSERT INTO order_items (order_id, product_id, quantity, price)
                 VALUES (?, ?, ?, ?)"
            );
            
            foreach ($this->getItems() as $item) {
                $stmt->execute([
                    $orderId,
                    $item['id'],
                    $item['quantity'],
                    $item['price']
                ]);
            }
            
            $this->pdo->commit();
            $this->clear();
            
            return $orderId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw new RuntimeException("Checkout failed: " . $e->getMessage());
        }
    }
}