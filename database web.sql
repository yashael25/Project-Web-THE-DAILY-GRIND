DROP DATABASE IF EXISTS daily_grind_cafe;
CREATE DATABASE daily_grind_cafe;
USE daily_grind_cafe;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    PASSWORD VARCHAR(255) NOT NULL,
    NAME VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (username, PASSWORD, NAME)
VALUES ('admin', MD5('admin123'), 'Administrator');

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    NAME VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (NAME) VALUES
('Coffee'),
('Non-Coffee'),
('Snack'),
('Dessert'),
('Main Course');

CREATE TABLE menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    NAME VARCHAR(100) NOT NULL,
    price INT NOT NULL,
    image VARCHAR(255),
    STATUS ENUM('available','sold_out') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE CASCADE
);

INSERT INTO menus (category_id, NAME, price, image) VALUES
(1,'Americano',15000,'americano.png'),
(1,'Cappuccino',20000,'capu.png'),
(1,'Matcha Latte',27000,'matcha.png'),
(2,'Iced Mint Tea',14000,'mint.png'),
(1,'Hot Butterscotch Caramel Latte',30000,'butter_hot.png'),
(1,'Iced Butterscotch Caramel Latte',32000,'butter_ice.png'),
(3,'Croissant',15000,'croissant.png'),
(3,'French Fries',20000,'fries.png'),
(4,'Brownies',18000,'brownies.png'),
(4,'Cheese Cake',25000,'cheesecake.png'),
(5,'Fried Rice',28000,'fried_rice.png'),
(5,'Chicken Katsu',34000,'katsu.png');

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(25) NOT NULL UNIQUE,
    total INT NOT NULL,
    STATUS ENUM('pending','processing','done','cancel') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_id INT NOT NULL,
    qty INT NOT NULL,
    price INT NOT NULL,
    subtotal INT NOT NULL,

    FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menus(id)
        ON DELETE CASCADE
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    method ENUM('cash','bank','ewallet','qris') NOT NULL,
    STATUS ENUM('pending','success','failed') DEFAULT 'pending',
    paid_at TIMESTAMP NULL,

    FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE
);

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    NAME VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE VIEW v_admin_orders AS
SELECT 
    o.id,
    o.order_code,
    o.total,
    p.method AS payment_method,
    p.status AS payment_status,
    o.status AS order_status,
    o.created_at
FROM orders o
LEFT JOIN payments p ON o.id = p.order_id;

ALTER TABLE orders
ADD payment_status ENUM('unpaid','paid') DEFAULT 'unpaid';



