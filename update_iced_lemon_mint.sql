USE restaurant_db;

-- Update only the Iced Lemon Mint photo path.
UPDATE menu_items
SET image = 'images/iced-lemon-mint.png'
WHERE item_name = 'Iced Lemon Mint';
