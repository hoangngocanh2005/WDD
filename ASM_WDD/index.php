<?php
$page_title = "Home";
require_once 'config/database.php';
require_once 'includes/header.php';

// Get featured products
$database = new Database();
$db = $database->getConnection();

$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          ORDER BY p.created_at DESC LIMIT 8";
$stmt = $db->prepare($query);
$stmt->execute();
$featured_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Hero Section -->
<section class="hero-section position-relative text-white">
    <!-- Ảnh nền mờ -->
    <div class="hero-bg" style="
        background-image: url('https://cdn.hpdecor.vn/wp-content/uploads/2022/01/cua-hang-thoi-trang-nam-unicus.jpg');
        background-size: cover;
        background-position: center;
        position: absolute;
        top: 0; left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        opacity: 0.4;
    "></div>

    <!-- Lớp phủ nội dung -->
    <div class="container position-relative z-1">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">NA Clothing Store</h1>
                <p class="lead mb-4">Modern Men's Fashion - Your Unique Style</p>
                <a href="#products" class="btn btn-primary btn-lg px-4 py-3 fw-bold">
                    <i class="fas fa-arrow-down me-2"></i>Explore Now
                </a>
            </div>
        </div>
    </div>
</section>



<!-- Features Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title fw-bold">Why Choose Us?</h2>
                <p class="section-subtitle text-muted">Reasons why NA Clothing Store becomes the top choice</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center p-4 h-100">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-shipping-fast fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Fast Delivery</h4>
                    <p class="text-muted mb-0">Nationwide delivery in 1-3 days with high-quality service</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center p-4 h-100">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-medal fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-3">High Quality</h4>
                    <p class="text-muted mb-0">Genuine products, guaranteed quality with reasonable prices</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center p-4 h-100">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-undo-alt fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Easy Returns</h4>
                    <p class="text-muted mb-0">30-day return support with flexible policy</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section id="products" class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title fw-bold">Featured Products</h2>
                <p class="section-subtitle text-muted">Our most popular products</p>
            </div>
        </div>
        
        <div class="row g-4">
            <?php foreach ($featured_products as $product): ?>
            <div class="col-lg-3 col-md-6">
                <div class="product-card h-100 shadow-sm">
                    <div class="product-image position-relative">
                        <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>" style="height: 250px; object-fit: cover;">
                        <div class="product-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.5); opacity: 0; transition: opacity 0.3s;">
                            <button class="btn btn-primary btn-sm add-to-cart" 
                                    data-product-id="<?php echo $product['id']; ?>">
                                <i class="fas fa-cart-plus me-2"></i>Add to Cart
                            </button>
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold mb-2"><?php echo $product['name']; ?></h5>
                        <p class="card-text text-muted mb-3"><?php echo $product['category_name']; ?></p>
                        <?php if (!empty($product['size'])): ?>
                            <p class="card-text mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-ruler me-1"></i>Size: <?php echo $product['size']; ?>
                                </small>
                            </p>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="product-price fw-bold text-primary fs-5"><?php echo number_format($product['price']); ?>đ</span>
                            <small class="text-muted"><?php echo $product['stock']; ?> items left</small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="products.php" class="btn btn-outline-primary btn-lg px-4 py-3 fw-bold">
                <i class="fas fa-eye me-2"></i>View All Products
            </a>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-3">Ready to explore new styles?</h2>
                <p class="lead mb-4">Join thousands of customers who trust NA Clothing Store</p>
            </div>
            <div class="col-lg-4 text-center">
                <a href="products.php" class="btn btn-light btn-lg px-4 py-3 fw-bold">
                    <i class="fas fa-shopping-bag me-2"></i>Shop Now
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    position: relative;
    overflow: hidden;
}

.hero-overlay {
    background: rgba(0,0,0,0.3);
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
}



.feature-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.product-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.product-card:hover .product-overlay {
    opacity: 1 !important;
}

.section-title {
    color: #2c3e50;
    margin-bottom: 1rem;
}

.section-subtitle {
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto;
}
</style>

<?php require_once 'includes/footer.php'; ?>