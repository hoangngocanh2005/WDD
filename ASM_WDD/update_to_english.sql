-- Update database to English
USE na_clothing_store;

-- Update categories to English
UPDATE categories SET name = 'Shirts' WHERE id = 1;
UPDATE categories SET name = 'T-Shirts' WHERE id = 2;
UPDATE categories SET name = 'Jeans' WHERE id = 3;
UPDATE categories SET name = 'Khaki Pants' WHERE id = 4;
UPDATE categories SET name = 'Jackets' WHERE id = 5;
UPDATE categories SET name = 'Accessories' WHERE id = 6;

-- Update products to English
UPDATE products SET 
    name = 'Classic White Shirt',
    description = 'Classic white office shirt, high-quality cotton material',
    color = 'White'
WHERE id = 1;

UPDATE products SET 
    name = 'Men\'s Polo T-Shirt',
    description = 'Sports polo t-shirt, breathable and comfortable',
    color = 'Navy Blue'
WHERE id = 2;

UPDATE products SET 
    name = 'Slim Fit Jeans',
    description = 'Men\'s slim fit jeans, youthful style',
    color = 'Dark Blue'
WHERE id = 3;

UPDATE products SET 
    name = 'Striped Shirt',
    description = 'Fashionable striped shirt, suitable for work',
    color = 'Blue White'
WHERE id = 4;

UPDATE products SET 
    name = 'Basic T-Shirt',
    description = 'Basic plain t-shirt, soft cotton material',
    color = 'Black'
WHERE id = 5;

UPDATE products SET 
    name = 'Chinos Khaki Pants',
    description = 'Men\'s chinos khaki pants, elegant style',
    color = 'Brown'
WHERE id = 6;

UPDATE products SET 
    name = 'Bomber Jacket',
    description = 'Sports bomber jacket, windproof',
    color = 'Black'
WHERE id = 7;

UPDATE products SET 
    name = 'Denim Shirt',
    description = 'Men\'s denim shirt, casual style',
    color = 'Denim Blue'
WHERE id = 8;

UPDATE products SET 
    name = 'Henley T-Shirt',
    description = 'Henley t-shirt with collar, vintage style',
    color = 'Gray'
WHERE id = 9;

UPDATE products SET 
    name = 'Ripped Jeans',
    description = 'Ripped jeans style, for young people',
    color = 'Light Blue'
WHERE id = 10;

UPDATE products SET 
    name = 'Hoodie Jacket',
    description = 'Warm hoodie jacket with kangaroo pocket',
    color = 'Dark Gray'
WHERE id = 11;

UPDATE products SET 
    name = 'Khaki Shorts',
    description = 'Summer khaki shorts, breathable',
    color = 'Beige'
WHERE id = 12;

-- Show updated data
SELECT 'Categories:' as table_name;
SELECT * FROM categories;

SELECT 'Products:' as table_name;
SELECT id, name, description, color FROM products ORDER BY id; 