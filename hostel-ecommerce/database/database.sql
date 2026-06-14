-- Hostel E-Commerce Database
-- Database: hostel_ecommerce

CREATE DATABASE IF NOT EXISTS hostel_ecommerce;
USE hostel_ecommerce;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    room_no VARCHAR(20),
    hostel_name VARCHAR(100),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(100) DEFAULT 'fa-box'
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default-product.png',
    rating DECIMAL(2,1) DEFAULT 0.0,
    stock INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'delivered', 'cancelled') DEFAULT 'pending',
    address VARCHAR(255),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order Items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Reviews table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating INT NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Wishlist table
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wishlist (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Contact Messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@hostel.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert categories
INSERT INTO categories (name, icon) VALUES
('Books', 'fa-book'),
('Electronics', 'fa-laptop'),
('Stationery', 'fa-pencil-alt'),
('Clothes', 'fa-tshirt'),
('Snacks', 'fa-utensils');

-- Insert sample products
INSERT INTO products (user_id, category_id, name, description, price, image, rating) VALUES
(1, 1, 'Engineering Mathematics', 'Complete engineering mathematics textbook for first year students', 250.00, 'https://images.unsplash.com/photo-1509228627152-72ae9ae6848d?w=400&q=80', 4.5),
(1, 1, 'Physics for Scientists', 'University physics textbook with solved examples', 350.00, 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=400&q=80', 4.0),
(1, 2, 'Wireless Bluetooth Earbuds', 'High quality wireless earbuds with noise cancellation', 1200.00, 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=400&q=80', 4.8),
(1, 2, 'USB Hub 4-Port', 'Compact USB 3.0 hub for laptops', 350.00, 'https://images.unsplash.com/photo-1625895197185-efcec01cffe0?w=400&q=80', 4.2),
(1, 3, 'Notebook Pack (5 pcs)', 'Pack of 5 ruled notebooks, 100 pages each', 150.00, 'https://images.unsplash.com/photo-1531346878377-a5be20888e57?w=400&q=80', 4.6),
(1, 3, 'Geometry Box', 'Complete geometry box with all essential tools', 120.00, 'https://images.unsplash.com/photo-1601979031925-424e53b6caaa?w=400&q=80', 4.3),
(1, 4, 'Cotton T-Shirt', 'Comfortable cotton t-shirt, available in all sizes', 450.00, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&q=80', 4.1),
(1, 4, 'Hoodie', 'Premium quality hoodie for winter', 899.00, 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?w=400&q=80', 4.7),
(1, 5, 'Instant Noodles Pack', 'Pack of 12 instant noodles, assorted flavors', 240.00, 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?w=400&q=80', 4.4),
(1, 5, 'Energy Drinks (6 pack)', 'Pack of 6 energy drinks for late night study sessions', 300.00, 'https://images.unsplash.com/photo-1527960471264-932f39eb5846?w=400&q=80', 3.9);

