-- Tạo database NA Clothing Store
CREATE DATABASE IF NOT EXISTS na_clothing_store;
USE na_clothing_store;

-- Bảng categories (danh mục sản phẩm)
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng users (người dùng)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng products (sản phẩm)
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category_id INT,
    stock INT DEFAULT 0,
    size VARCHAR(50),
    color VARCHAR(50),
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Bảng product_sizes (size chi tiết của sản phẩm)
CREATE TABLE product_sizes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    size_name VARCHAR(20) NOT NULL,
    stock_quantity INT DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Bảng cart (giỏ hàng)
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    selected_size VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Bảng orders (đơn hàng)
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Bảng order_items (chi tiết đơn hàng)
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    size VARCHAR(20),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Thêm dữ liệu mẫu cho categories
INSERT INTO categories (name) VALUES 
('Áo sơ mi'),
('Áo thun'),
('Quần jeans'),
('Quần kaki'),
('Áo khoác'),
('Phụ kiện');

-- Thêm dữ liệu mẫu cho products
INSERT INTO products (name, description, price, image, category_id, stock, size, color) VALUES 
('Áo sơ mi trắng cổ điển', 'Áo sơ mi trắng công sở, chất liệu cotton cao cấp', 299000, 'https://images.pexels.com/photos/7679720/pexels-photo-7679720.jpeg', 1, 50, 'M,L,XL', 'Trắng'),
('Áo thun polo nam', 'Áo thun polo thể thao, thoáng mát', 199000, 'https://images.pexels.com/photos/8532616/pexels-photo-8532616.jpeg', 2, 30, 'S,M,L,XL', 'Xanh navy'),
('Quần jeans slim fit', 'Quần jeans nam dáng slim, phong cách trẻ trung', 450000, 'https://images.pexels.com/photos/1598507/pexels-photo-1598507.jpeg', 3, 25, '29,30,31,32,33', 'Xanh đen'),
('Áo sơ mi kẻ sọc', 'Áo sơ mi kẻ sọc thời trang, phù hợp đi làm', 349000, 'https://images.pexels.com/photos/8532612/pexels-photo-8532612.jpeg', 1, 40, 'M,L,XL', 'Xanh trắng'),
('Áo thun basic', 'Áo thun trơn cơ bản, chất cotton mềm mại', 149000, 'https://images.pexels.com/photos/8532617/pexels-photo-8532617.jpeg', 2, 60, 'S,M,L,XL,XXL', 'Đen'),
('Quần kaki chinos', 'Quần kaki nam dáng chinos, thanh lịch', 389000, 'https://images.pexels.com/photos/1598505/pexels-photo-1598505.jpeg', 4, 35, '29,30,31,32,33', 'Nâu'),
('Áo khoác bomber', 'Áo khoác bomber thể thao, chống gió', 599000, 'https://images.pexels.com/photos/7679721/pexels-photo-7679721.jpeg', 5, 20, 'M,L,XL', 'Đen'),
('Áo sơ mi jean', 'Áo sơ mi jean nam, phong cách casual', 279000, 'https://images.pexels.com/photos/8532613/pexels-photo-8532613.jpeg', 1, 45, 'S,M,L,XL', 'Xanh jean'),
('Áo thun henley', 'Áo thun henley có cổ bẻ, phong cách vintage', 179000, 'https://images.pexels.com/photos/8532615/pexels-photo-8532615.jpeg', 2, 35, 'M,L,XL', 'Xám'),
('Quần jeans rách', 'Quần jeans rách phong cách, dành cho giới trẻ', 489000, 'https://images.pexels.com/photos/1598506/pexels-photo-1598506.jpeg', 3, 15, '29,30,31,32', 'Xanh nhạt'),
('Áo khoác hoodie', 'Áo khoác hoodie ấm áp, có túi kangaroo', 459000, 'https://images.pexels.com/photos/7679722/pexels-photo-7679722.jpeg', 5, 30, 'S,M,L,XL', 'Xám đậm'),
('Quần short kaki', 'Quần short kaki mùa hè, thoáng mát', 229000, 'https://images.pexels.com/photos/1598504/pexels-photo-1598504.jpeg', 4, 40, '29,30,31,32,33', 'Be');

-- Thêm dữ liệu mẫu cho product_sizes
INSERT INTO product_sizes (product_id, size_name, stock_quantity) VALUES 
(1, 'M', 15), (1, 'L', 20), (1, 'XL', 15),
(2, 'S', 8), (2, 'M', 10), (2, 'L', 7), (2, 'XL', 5),
(3, '29', 5), (3, '30', 8), (3, '31', 6), (3, '32', 4), (3, '33', 2),
(4, 'M', 12), (4, 'L', 15), (4, 'XL', 13),
(5, 'S', 15), (5, 'M', 20), (5, 'L', 15), (5, 'XL', 8), (5, 'XXL', 2),
(6, '29', 7), (6, '30', 10), (6, '31', 8), (6, '32', 6), (6, '33', 4),
(7, 'M', 8), (7, 'L', 7), (7, 'XL', 5),
(8, 'S', 12), (8, 'M', 15), (8, 'L', 10), (8, 'XL', 8),
(9, 'M', 12), (9, 'L', 15), (9, 'XL', 8),
(10, '29', 4), (10, '30', 5), (10, '31', 3), (10, '32', 3),
(11, 'S', 8), (11, 'M', 12), (11, 'L', 7), (11, 'XL', 3),
(12, '29', 10), (12, '30', 12), (12, '31', 8), (12, '32', 6), (12, '33', 4);

-- Thêm user mẫu (password: 123456)
INSERT INTO users (username, email, password, full_name, phone, address) VALUES 
('admin', 'admin@naclothing.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', '0123456789', 'Hà Nội');