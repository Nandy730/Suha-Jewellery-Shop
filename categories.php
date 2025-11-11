<?php
require_once 'config/database.php';
$conn = getDBConnection();
require_once 'includes/header.php';

$query = "SELECT c.*, COUNT(p.id) as product_count 
          FROM categories c 
          LEFT JOIN products p ON c.id = p.category_id 
          GROUP BY c.id 
          ORDER BY c.name";
$result = $conn->query($query);
?>

<section class="categories-page">
    <div class="container">
        <div class="page-header">
            <h1>Our Categories</h1>
            <p>Browse our jewellery by category</p>
        </div>

        <div class="categories-grid-large">
            <?php
            $cat_images = [
                1 => "https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=600&h=400&fit=crop",
                2 => "https://images.unsplash.com/photo-1603561591411-07134e71a2a9?w=600&h=400&fit=crop",
                3 => "https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=600&h=400&fit=crop",
                4 => "https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=600&h=400&fit=crop"
            ];
            
            while ($category = $result->fetch_assoc()) {
                $cat_image = $cat_images[$category['id']] ?? "https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=600&h=400&fit=crop";
            ?>
            <div class="category-card-large">
                <a href="products.php?category=<?php echo $category['id']; ?>">
                    <img src="<?php echo $cat_image; ?>" alt="<?php echo $category['name']; ?>">
                    <div class="category-overlay-large">
                        <h3><?php echo $category['name']; ?></h3>
                        <p><?php echo $category['description']; ?></p>
                        <span class="product-count"><?php echo $category['product_count']; ?> Products</span>
                    </div>
                </a>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

