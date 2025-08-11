<?php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Add is_featured column if not exists
    $sql = "ALTER TABLE products ADD COLUMN IF NOT EXISTS is_featured BOOLEAN DEFAULT FALSE";
    $db->exec($sql);
    echo "✓ Added is_featured column successfully!<br>";
    
    // Update categories to English
    $categories = [
        1 => 'Shirts',
        2 => 'T-Shirts', 
        3 => 'Jeans',
        4 => 'Khaki Pants',
        5 => 'Jackets',
        6 => 'Accessories'
    ];
    
    foreach ($categories as $id => $name) {
        $sql = "UPDATE categories SET name = :name WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }
    echo "✓ Updated categories to English successfully!<br>";
    
    // Update products to English
    $products = [
        1 => ['name' => 'Classic White Shirt', 'description' => 'Classic white office shirt, high-quality cotton material', 'color' => 'White'],
        2 => ['name' => 'Men\'s Polo T-Shirt', 'description' => 'Sports polo t-shirt, breathable and comfortable', 'color' => 'Navy Blue'],
        3 => ['name' => 'Slim Fit Jeans', 'description' => 'Men\'s slim fit jeans, youthful style', 'color' => 'Dark Blue'],
        4 => ['name' => 'Striped Shirt', 'description' => 'Fashionable striped shirt, suitable for work', 'color' => 'Blue White'],
        5 => ['name' => 'Basic T-Shirt', 'description' => 'Basic plain t-shirt, soft cotton material', 'color' => 'Black'],
        6 => ['name' => 'Chinos Khaki Pants', 'description' => 'Men\'s chinos khaki pants, elegant style', 'color' => 'Brown'],
        7 => ['name' => 'Bomber Jacket', 'description' => 'Sports bomber jacket, windproof', 'color' => 'Black'],
        8 => ['name' => 'Denim Shirt', 'description' => 'Men\'s denim shirt, casual style', 'color' => 'Denim Blue'],
        9 => ['name' => 'Henley T-Shirt', 'description' => 'Henley t-shirt with collar, vintage style', 'color' => 'Gray'],
        10 => ['name' => 'Ripped Jeans', 'description' => 'Ripped jeans style, for young people', 'color' => 'Light Blue'],
        11 => ['name' => 'Hoodie Jacket', 'description' => 'Warm hoodie jacket with kangaroo pocket', 'color' => 'Dark Gray'],
        12 => ['name' => 'Khaki Shorts', 'description' => 'Summer khaki shorts, breathable', 'color' => 'Beige']
    ];
    
    foreach ($products as $id => $product) {
        $sql = "UPDATE products SET name = :name, description = :description, color = :color WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':name', $product['name']);
        $stmt->bindParam(':description', $product['description']);
        $stmt->bindParam(':color', $product['color']);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }
    echo "✓ Updated products to English successfully!<br>";
    
    // Set featured products
    $sql = "UPDATE products SET is_featured = TRUE WHERE id IN (1, 2, 3, 4, 5, 6, 7, 8)";
    $db->exec($sql);
    echo "✓ Set featured products successfully!<br>";
    
    // Show results
    echo "<h3>Updated Categories:</h3>";
    $sql = "SELECT * FROM categories ORDER BY id";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Name</th></tr>";
    foreach ($categories as $category) {
        echo "<tr><td>{$category['id']}</td><td>{$category['name']}</td></tr>";
    }
    echo "</table>";
    
    echo "<h3>Updated Products:</h3>";
    $sql = "SELECT id, name, description, color, is_featured FROM products ORDER BY id";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Name</th><th>Description</th><th>Color</th><th>Featured</th></tr>";
    foreach ($products as $product) {
        echo "<tr><td>{$product['id']}</td><td>{$product['name']}</td><td>{$product['description']}</td><td>{$product['color']}</td><td>" . ($product['is_featured'] ? 'Yes' : 'No') . "</td></tr>";
    }
    echo "</table>";
    
    echo "<br><strong>✓ Database updated successfully! All text has been converted to English.</strong>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?> 