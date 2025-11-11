<?php
require_once 'config/database.php';
$conn = getDBConnection();
require_once 'includes/header.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id > 0) {
    $query = "SELECT p.*, c.name as category_name FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE p.id = $product_id";
    $result = $conn->query($query);
    $product = $result->fetch_assoc();
    
    if (!$product) {
        header("Location: products.php");
        exit;
    }
    
    $product_image = "https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=800&h=800&fit=crop";
    $image_map = [
        1 => "https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=800&h=800&fit=crop",
        2 => "https://images.unsplash.com/photo-1603561591411-07134e71a2a9?w=800&h=800&fit=crop",
        3 => "https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=800&h=800&fit=crop",
        4 => "https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=800&h=800&fit=crop",
        5 => "https://images.unsplash.com/photo-1573408301185-9146fe634ad0?w=800&h=800&fit=crop",
        6 => "https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=800&h=800&fit=crop",
        7 => "https://images.unsplash.com/photo-1611955167811-4711904bb9f0?w=800&h=800&fit=crop",
        8 => "https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=800&h=800&fit=crop"
    ];
    if (isset($image_map[$product_id])) {
        $product_image = $image_map[$product_id];
    }
} else {
    header("Location: products.php");
    exit;
}
?>

<section class="product-detail-page">
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">Home</a> / 
            <a href="products.php">Products</a> / 
            <span><?php echo $product['name']; ?></span>
        </div>

        <div class="product-detail">
            <div class="product-detail-image">
                <img src="<?php echo $product_image; ?>" alt="<?php echo $product['name']; ?>">
            </div>

            <div class="product-detail-info">
                <span class="product-category"><?php echo $product['category_name']; ?></span>
                <h1><?php echo $product['name']; ?></h1>
                <div class="product-price-large">$<?php echo number_format($product['price'], 2); ?></div>
                
                <div class="product-description">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>

                <div class="product-stock">
                    <?php if ($product['stock'] > 0): ?>
                        <span class="in-stock"><i class="fas fa-check-circle"></i> In Stock (<?php echo $product['stock']; ?> available)</span>
                    <?php else: ?>
                        <span class="out-of-stock"><i class="fas fa-times-circle"></i> Out of Stock</span>
                    <?php endif; ?>
                </div>

                <div class="product-actions">
                    <div class="quantity-selector">
                        <label>Quantity:</label>
                        <input type="number" id="quantity" min="1" max="<?php echo $product['stock']; ?>" value="1">
                    </div>
                    <button class="btn btn-primary btn-large btn-add-cart" data-id="<?php echo $product['id']; ?>">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                </div>

                <div class="product-features">
                    <h3>Features</h3>
                    <ul>
                        <li><i class="fas fa-check"></i> Premium Quality Materials</li>
                        <li><i class="fas fa-check"></i> Authenticity Guaranteed</li>
                        <li><i class="fas fa-check"></i> Free Shipping Available</li>
                        <li><i class="fas fa-check"></i> 30-Day Return Policy</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

