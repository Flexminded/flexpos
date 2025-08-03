CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naam VARCHAR(100) NOT NULL,
    wachtwoord VARCHAR(255) NOT NULL,
    rol ENUM('admin','medewerker') DEFAULT 'medewerker'
);

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naam VARCHAR(100) NOT NULL
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naam VARCHAR(100) NOT NULL
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    naam VARCHAR(100) NOT NULL,
    prijs DECIMAL(10,2) NOT NULL,
    voorraad INT DEFAULT 0,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    user_id INT,
    totaal DECIMAL(10,2) DEFAULT 0,
    betaald TINYINT(1) DEFAULT 0,
    aangemaakt_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    hoeveelheid INT NOT NULL,
    prijs DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);
INSERT INTO users (naam,wachtwoord,rol) VALUES ('admin','$2y$12$j4RIsm.oRm4yI3UE2TcbS.x4i5rPNE5uNPTkKW.THt6Z/X6JfVGnq','admin');
