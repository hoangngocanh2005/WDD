<?php
$page_title = "Checkout";
require_once 'config/database.php';
require_once 'config/session.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();

$message = '';
$error = '';

// Handle checkout process
if ($_POST && isset($_POST['action']) && $_POST['action'] == 'checkout') {
    try {
        // Start transaction
        $db->beginTransaction();
        
        // Get cart items
        $query = "SELECT c.*, p.name, p.price, p.stock 
                  FROM cart c 
                  JOIN products p ON c.product_id = p.id 
                  WHERE c.user_id = :user_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->execute();
        $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($cart_items) == 0) {
            throw new Exception("Cart is empty!");
        }
        
        // Calculate total
        $total_amount = 0;
        foreach ($cart_items as $item) {
            $total_amount += $item['price'] * $item['quantity'];
        }
        
        // Get shipping address from form
        $shipping_address = $_POST['shipping_address'] ?? '';
        if (empty($shipping_address)) {
            throw new Exception("Please enter shipping address!");
        }
        
        // Create order
        $query = "INSERT INTO orders (user_id, total_amount, status, shipping_address, created_at) 
                  VALUES (:user_id, :total_amount, 'pending', :shipping_address, NOW())";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->bindParam(':total_amount', $total_amount);
        $stmt->bindParam(':shipping_address', $shipping_address);
        $stmt->execute();
        
        $order_id = $db->lastInsertId();
        
        // Create order items
        foreach ($cart_items as $item) {
            $query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                      VALUES (:order_id, :product_id, :quantity, :price)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':order_id', $order_id);
            $stmt->bindParam(':product_id', $item['product_id']);
            $stmt->bindParam(':quantity', $item['quantity']);
            $stmt->bindParam(':price', $item['price']);
            $stmt->execute();
            
            // Update product stock
            $new_stock = $item['stock'] - $item['quantity'];
            if ($new_stock < 0) {
                throw new Exception("Product {$item['name']} is out of stock!");
            }
            
            $query = "UPDATE products SET stock = :stock WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':stock', $new_stock);
            $stmt->bindParam(':id', $item['product_id']);
            $stmt->execute();
        }
        
        // Clear cart
        $query = "DELETE FROM cart WHERE user_id = :user_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->execute();
        
        // Commit transaction
        $db->commit();
        
        $message = "Order placed successfully! Order ID: #" . $order_id;
        
    } catch (Exception $e) {
        // Rollback transaction
        $db->rollback();
        $error = $e->getMessage();
    }
}

// Get cart items for display
$query = "SELECT c.*, p.name, p.price, p.image, p.stock 
          FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = :user_id 
          ORDER BY c.created_at DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

require_once 'includes/header.php';
?>

<div class="container mt-5 pt-5">
    <h2 class="mb-4">Checkout</h2>
    
    <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (count($cart_items) > 0): ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order Information</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item border-bottom py-3">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="<?php echo $item['image']; ?>" class="img-fluid rounded" alt="<?php echo $item['name']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <h6><?php echo $item['name']; ?></h6>
                                    <small class="text-muted">Quantity: <?php echo $item['quantity']; ?></small>
                                    <?php if (!empty($item['size'])): ?>
                                    <br><small class="text-muted">
                                        <i class="fas fa-ruler me-1"></i>Size: <?php echo $item['size']; ?>
                                    </small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-3">
                                    <span class="fw-bold">$<?php echo number_format($item['price']); ?></span>
                                </div>
                                <div class="col-md-3 text-end">
                                    <div class="fw-bold">$<?php echo number_format($item['price'] * $item['quantity']); ?></div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Shipping Information</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="checkout">
                            <div class="mb-3">
                                <label for="shipping_address" class="form-label">Shipping Address *</label>
                                <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" required placeholder="Enter detailed shipping address..."><?php echo $_POST['shipping_address'] ?? ''; ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                                    <label class="form-check-label" for="cod">
                                        Cash on Delivery (COD)
                                    </label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg">Confirm Order</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Items:</span>
                            <span><?php echo count($cart_items); ?> items</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>$<?php echo number_format($total); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span>Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong class="text-primary">$<?php echo number_format($total); ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
            <h4>Empty Cart</h4>
            <p class="text-muted">You don't have any products in your cart</p>
            <a href="index.php" class="btn btn-primary">Continue Shopping</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?> 