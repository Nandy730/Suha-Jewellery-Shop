<?php
require_once 'config/database.php';
$conn = getDBConnection();
require_once 'includes/header.php';

// Initialize cart session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart
if (isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    header("Location: cart.php");
    exit;
}

// Handle remove from cart
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit;
}

// Handle update quantity
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        if ($quantity > 0) {
            $_SESSION['cart'][$product_id] = $quantity;
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    header("Location: cart.php");
    exit;
}

// Get cart products
$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $product_ids = implode(',', array_keys($_SESSION['cart']));
    $query = "SELECT * FROM products WHERE id IN ($product_ids)";
    $result = $conn->query($query);
    
    while ($product = $result->fetch_assoc()) {
        $quantity = $_SESSION['cart'][$product['id']];
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;
        $cart_items[] = [
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}
?>

<section class="cart-page">
    <div class="container">
        <div class="page-header">
            <h1>Shopping Cart</h1>
        </div>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h2>Your cart is empty</h2>
                <p>Add some beautiful jewellery to your cart!</p>
                <a href="products.php" class="btn btn-primary">Continue Shopping</a>
            </div>
        <?php else: ?>
            <form method="POST" action="cart.php">
                <div class="cart-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $image_map = [
                                1 => "https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=150&h=150&fit=crop",
                                2 => "https://images.unsplash.com/photo-1603561591411-07134e71a2a9?w=150&h=150&fit=crop",
                                3 => "https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=150&h=150&fit=crop",
                                4 => "https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=150&h=150&fit=crop",
                                5 => "https://images.unsplash.com/photo-1573408301185-9146fe634ad0?w=150&h=150&fit=crop",
                                6 => "https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=150&h=150&fit=crop",
                                7 => "https://images.unsplash.com/photo-1611955167811-4711904bb9f0?w=150&h=150&fit=crop",
                                8 => "https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=150&h=150&fit=crop"
                            ];
                            
                            foreach ($cart_items as $item):
                                $product = $item['product'];
                                $product_image = $image_map[$product['id']] ?? "https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=150&h=150&fit=crop";
                            ?>
                            <tr>
                                <td>
                                    <div class="cart-product">
                                        <img src="<?php echo $product_image; ?>" alt="<?php echo $product['name']; ?>">
                                        <div>
                                            <h3><?php echo $product['name']; ?></h3>
                                        </div>
                                    </div>
                                </td>
                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                                <td>
                                    <input type="number" name="quantity[<?php echo $product['id']; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" min="1" 
                                           max="<?php echo $product['stock']; ?>" class="quantity-input">
                                </td>
                                <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                                <td>
                                    <a href="cart.php?remove=<?php echo $product['id']; ?>" class="btn-remove">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="cart-actions">
                    <a href="products.php" class="btn btn-secondary">Continue Shopping</a>
                    <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                </div>

                <div class="cart-summary">
                    <div class="summary-box">
                        <h3>Order Summary</h3>
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>$<?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping:</span>
                            <span>Free</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span>$<?php echo number_format($total, 2); ?></span>
                        </div>
                        <button type="button" class="btn btn-primary btn-large btn-checkout">Proceed to Checkout</button>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

