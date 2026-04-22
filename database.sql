SET NAMES utf8mb4;
SET time_zone = "+00:00";

-- TransAuct v2 — Upgraded Schema

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    company VARCHAR(100),
    role ENUM('buyer','seller','admin') DEFAULT 'buyer',
    avatar_color VARCHAR(7) DEFAULT '#185FA5',
    is_verified TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE auctions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    type ENUM('vehicle','freight') NOT NULL,
    category VARCHAR(50) DEFAULT '',
    location VARCHAR(100) DEFAULT '',
    starting_price DECIMAL(12,2) NOT NULL,
    reserve_price DECIMAL(12,2) DEFAULT 0,
    current_price DECIMAL(12,2) NOT NULL,
    buy_now_price DECIMAL(12,2) DEFAULT 0,
    images TEXT DEFAULT '',
    seller_id INT NOT NULL,
    status ENUM('pending','active','closed','cancelled') DEFAULT 'pending',
    featured TINYINT(1) DEFAULT 0,
    views INT DEFAULT 0,
    ends_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id)
);

CREATE TABLE bids (
    id INT AUTO_INCREMENT PRIMARY KEY,
    auction_id INT NOT NULL,
    buyer_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    status ENUM('pending','accepted','rejected','withdrawn') DEFAULT 'pending',
    is_auto TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (auction_id) REFERENCES auctions(id),
    FOREIGN KEY (buyer_id) REFERENCES users(id)
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bid_id INT NOT NULL,
    auction_id INT NOT NULL,
    buyer_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    method ENUM('bank_transfer','upi','cash','cheque') NOT NULL,
    reference VARCHAR(100),
    status ENUM('pending','confirmed','failed') DEFAULT 'pending',
    receipt_path VARCHAR(255),
    notes TEXT,
    confirmed_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bid_id) REFERENCES bids(id),
    FOREIGN KEY (auction_id) REFERENCES auctions(id),
    FOREIGN KEY (buyer_id) REFERENCES users(id)
);

CREATE TABLE watchlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    auction_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (user_id, auction_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (auction_id) REFERENCES auctions(id)
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type VARCHAR(50),
    message TEXT,
    link VARCHAR(255),
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Seed: admin (password: admin123)
INSERT INTO users (name,email,password,role,is_verified,avatar_color) VALUES
('Admin','admin@transauct.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin',1,'#1a1a2e');

-- Seed: seller (password: password)
INSERT INTO users (name,email,password,role,phone,company,is_verified,avatar_color) VALUES
('Ravi Sharma','seller@transauct.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','seller','9876543210','RS Transports',1,'#e67e22'),
('Priya Logistics','buyer@transauct.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','buyer','9123456780','Priya Logistics',1,'#27ae60');

-- Sample auctions
INSERT INTO auctions (title,description,type,category,location,starting_price,current_price,buy_now_price,seller_id,status,featured,ends_at) VALUES
('2021 Toyota Hilux 4x4 Double Cab','Excellent condition, 45,000 km driven. All original parts, full service history. New tyres, fresh oil change.','vehicle','Pickup Truck','Bangalore, KA',850000,920000,1200000,2,'active',1,DATE_ADD(NOW(),INTERVAL 2 DAY)),
('12-Ton Dry Cargo — Mumbai to Delhi','Full truckload available, departs Friday. Refrigeration optional. Experienced driver available.','freight','Full Truckload','Mumbai → Delhi',75000,82000,0,2,'active',1,DATE_ADD(NOW(),INTERVAL 1 DAY)),
('2019 Tata LPT 2518 Tipper','Mining use tipper, well maintained, new tyres fitted, hydraulics in excellent condition.','vehicle','Heavy Truck','Pune, MH',1400000,1520000,0,2,'active',0,DATE_ADD(NOW(),INTERVAL 3 DAY)),
('FCL 20ft Container — Chennai Port','20 foot full container load, Chennai to Singapore. Documents ready, departure in 5 days.','freight','Container Freight','Chennai Port',145000,145000,200000,2,'active',1,DATE_ADD(NOW(),INTERVAL 5 DAY)),
('2020 Ashok Leyland Bus 45-Seat','Low-floor AC intercity bus. Well maintained, 80,000 km. All fitness certificates valid.','vehicle','Bus','Hyderabad, TS',2200000,2200000,0,2,'active',0,DATE_ADD(NOW(),INTERVAL 4 DAY)),
('LTL Parcel Lot — Bangalore to Kochi','Mixed parcel lot 3 tons, Bangalore to Kochi. Insurance included. Next day pickup.','freight','Part Truckload','Bangalore → Kochi',18000,18000,25000,2,'active',0,DATE_ADD(NOW(),INTERVAL 1 DAY));

-- Sample bids
INSERT INTO bids (auction_id,buyer_id,amount,status) VALUES (1,3,920000,'accepted'),(2,3,82000,'pending');

-- Sample notification
INSERT INTO notifications (user_id,type,message,link) VALUES (3,'bid_accepted','Your bid of ₹9,20,000 on Toyota Hilux was accepted!','/my_bids.php');
