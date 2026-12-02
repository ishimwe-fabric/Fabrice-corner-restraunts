CREATE DATABASE IF NOT EXISTS restaurant_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant_db;

CREATE TABLE IF NOT EXISTS menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  item_name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  reservation_date DATE NOT NULL,
  reservation_time TIME NOT NULL,
  guests INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  subject VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO menu_items (item_name, category, description, price, image) VALUES
('Grilled Chicken Bowl', 'Main Course', 'Tender grilled chicken served with fresh greens and a house dressing.', 8500, 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=900&q=80'),
('Savanna Garden Salad', 'Starters', 'Crisp seasonal vegetables, avocado and a light citrus dressing.', 5500, 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=80'),
('Creamy Pasta', 'Main Course', 'Pasta tossed in a smooth creamy sauce with herbs and parmesan.', 7500, 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=900&q=80'),
('Beef Burger', 'Main Course', 'Juicy beef patty with lettuce, tomato and our signature sauce.', 8000, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=900&q=80'),
('Fresh Fruit Plate', 'Desserts', 'A colourful selection of fresh seasonal fruits.', 4000, 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=900&q=80'),
('Chocolate Cake', 'Desserts', 'Rich chocolate cake served with a smooth chocolate finish.', 4500, 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=900&q=80'),
('Fresh Passion Juice', 'Drinks', 'Refreshing passion fruit juice, freshly prepared.', 2500, 'https://images.unsplash.com/photo-1546173159-315724a31696?auto=format&fit=crop&w=900&q=80'),
('Iced Lemon Mint', 'Drinks', 'Cool lemon drink with fresh mint for a bright finish.', 2500, 'images/iced-lemon-mint.png');
