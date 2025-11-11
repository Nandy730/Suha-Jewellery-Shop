<?php
require_once 'config/database.php';
$conn = getDBConnection();
require_once 'includes/header.php';

// Get featured products
$featured_query = "SELECT * FROM products WHERE featured = 1 ORDER BY created_at DESC LIMIT 6";
$featured_result = $conn->query($featured_query);
?>

<!-- Banner Section -->
<section class="banner">
    <div class="banner-slide active">
        <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=1920&h=800&fit=crop" alt="Luxury Jewellery Collection" class="banner-image">
        <div class="banner-content">
            <h2>Exquisite Jewellery Collection</h2>
            <p>Discover timeless elegance and sophistication</p>
            <a href="products.php" class="btn btn-primary">Shop Now</a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Shop by Category</h2>
        <div class="categories-grid">
            <?php
            $cat_query = "SELECT * FROM categories LIMIT 4";
            $cat_result = $conn->query($cat_query);
            
            while ($category = $cat_result->fetch_assoc()) {
                $cat_image = "https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=400&h=300&fit=crop";
                if ($category['id'] == 1) $cat_image = "https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=400&h=300&fit=crop";
                if ($category['id'] == 2) $cat_image = "https://images.unsplash.com/photo-1603561591411-07134e71a2a9?w=400&h=300&fit=crop";
                if ($category['id'] == 3) $cat_image = "https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=400&h=300&fit=crop";
                if ($category['id'] == 4) $cat_image = "https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=400&h=300&fit=crop";
            ?>
            <div class="category-card">
                <a href="products.php?category=<?php echo $category['id']; ?>">
                    <img src="<?php echo $cat_image; ?>" alt="<?php echo $category['name']; ?>">
                    <div class="category-overlay">
                        <h3><?php echo $category['name']; ?></h3>
                    </div>
                </a>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="featured-products">
    <div class="container">
        <h2 class="section-title">Featured Products</h2>
        <div class="products-grid">
            <?php
            if ($featured_result->num_rows > 0) {
                while ($product = $featured_result->fetch_assoc()) {
                    $product_image = "https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=400&h=400&fit=crop";
                    // Different images for different products
                    $image_map = [
                        1 => "https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=400&h=400&fit=crop",
                        2 => "https://images.unsplash.com/photo-1603561591411-07134e71a2a9?w=400&h=400&fit=crop",
                        3 => "https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=400&h=400&fit=crop",
                        4 => "https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=400&h=400&fit=crop",
                        5 => "https://images.unsplash.com/photo-1573408301185-9146fe634ad0?w=400&h=400&fit=crop",
                        6 => "https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=400&h=400&fit=crop",
                        7 => "https://images.unsplash.com/photo-1611955167811-4711904bb9f0?w=400&h=400&fit=crop",
                        8 => "https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=400&h=400&fit=crop"
                    ];
                    if (isset($image_map[$product['id']])) {
                        $product_image = $image_map[$product['id']];
                    }
            ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="<?php echo $product_image; ?>" alt="<?php echo $product['name']; ?>">
                    <div class="product-overlay">
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-view">View Details</a>
                    </div>
                </div>
                <div class="product-info">
                    <h3><?php echo $product['name']; ?></h3>
                    <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                    <button class="btn btn-add-cart" data-id="<?php echo $product['id']; ?>">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                </div>
            </div>
            <?php 
                }
            } else {
                echo "<p>No featured products available.</p>";
            }
            ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

