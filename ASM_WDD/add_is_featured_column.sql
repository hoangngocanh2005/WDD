-- Script để thêm cột is_featured vào bảng products
USE na_clothing_store;

-- Thêm cột is_featured nếu chưa tồn tại
ALTER TABLE products ADD COLUMN IF NOT EXISTS is_featured BOOLEAN DEFAULT FALSE;

-- Cập nhật một số sản phẩm thành sản phẩm nổi bật
UPDATE products SET is_featured = TRUE WHERE id IN (1, 2, 3, 4, 5, 6, 7, 8);

-- Hiển thị kết quả
SELECT id, name, is_featured FROM products ORDER BY id; 