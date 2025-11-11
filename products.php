<?php
require_once 'config/database.php';
$conn = getDBConnection();
require_once 'includes/header.php';

$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Build query
$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE 1=1";

if ($category_filter > 0) {
    $query .= " AND p.category_id = $category_filter";
}

if (!empty($search)) {
    $query .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}

$query .= " ORDER BY p.created_at DESC";

$result = $conn->query($query);

// Get categories for filter
$categories_query = "SELECT * FROM categories";
$categories_result = $conn->query($categories_query);
?>

<section class="products-page">
    <div class="container">
        <div class="page-header">
            <h1>Our Products</h1>
            <p>Discover our exquisite collection of premium jewellery</p>
        </div>

        <div class="products-filter">
            <form method="GET" action="products.php" class="filter-form">
                <div class="filter-group">
                    <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>" class="search-input">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
                </div>
                <div class="filter-group">
                    <select name="category" class="category-select">
                        <option value="">All Categories</option>
                        <?php
                        while ($cat = $categories_result->fetch_assoc()) {
                            $selected = ($category_filter == $cat['id']) ? 'selected' : '';
                            echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" class="btn btn-secondary">Filter</button>
                </div>
            </form>
        </div>

        <div class="products-grid">
            <?php
            if ($result->num_rows > 0) {
                while ($product = $result->fetch_assoc()) {
                    $product_image = "https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=400&h=400&fit=crop";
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
                    <span class="product-category"><?php echo $product['category_name']; ?></span>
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
                echo "<div class='no-products'><p>No products found. Try a different search or category.</p></div>";
            }
            ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

