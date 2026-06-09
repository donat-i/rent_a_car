CREATE DATABASE IF NOT EXISTS rent_a_car;
USE rent_a_car;

-- --------------------------------------------------------
-- Table structure for users (adminët)
-- --------------------------------------------------------
CREATE TABLE users(
	id int(11) NOT NULL AUTO_INCREMENT,
	firstname VARCHAR(30),
	lastname VARCHAR(30),
	phone VARCHAR(30),
	email VARCHAR(255),
	password VARCHAR(100),
	role VARCHAR(50) DEFAULT 'admin',
	PRIMARY KEY (id)
);

-- --------------------------------------------------------
-- Table structure for categories (kategoritë e makinave)
-- --------------------------------------------------------
CREATE TABLE categories(
	id int(11) NOT NULL AUTO_INCREMENT,
	name VARCHAR(40) NOT NULL,
	description text NOT NULL,
	created_at timestamp NULL DEFAULT NULL,
	updated_at timestamp NULL DEFAULT NULL,
	PRIMARY KEY (id)
);

-- --------------------------------------------------------
-- Table structure for cars (makinat)
-- --------------------------------------------------------
CREATE TABLE cars(
	id int(11) NOT NULL AUTO_INCREMENT,
	category_id int(11) NOT NULL,
	car_name varchar(150) NOT NULL,
	car_description text NOT NULL,
	author int(11) NOT NULL,
    contact_phone VARCHAR(30) DEFAULT NULL,
	price_per_day decimal(10,2) NOT NULL,
	tags varchar(150) NOT NULL,
	published_date datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
	km_limit_per_day int(11) DEFAULT NULL, 
	PRIMARY KEY (id),
	FOREIGN KEY (author) REFERENCES users(id) ON DELETE CASCADE,
	FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

ALTER TABLE cars
ADD COLUMN photo VARCHAR(255) AFTER km_limit_per_day;

ALTER TABLE cars MODIFY COLUMN km_limit_per_day VARCHAR(20) DEFAULT 'UNLIMITED';


-- --------------------------------------------------------
-- INSERT USERS
-- --------------------------------------------------------
INSERT INTO users (firstname, lastname, phone, email, password, role)
VALUES
('Donat', 'Islami', '123456789', 'donatt.islami@gmail.com', '123456', 'admin'),
('Administrator', 'RENT A CAR', '987654321', 'donqqe@gmail.com', '123456', 'admin');

-- --------------------------------------------------------
-- INSERT CATEGORIES
-- --------------------------------------------------------
INSERT INTO categories (name, description)
VALUES
('Supersportive', 'Makina sportive dhe luksoze'),
('SUV', 'Makina të mëdha dhe të fuqishme'),
('Luxury', 'Makina luksoze për biznes dhe udhëtime'),
('Sedan', 'Makina sedan për përdorim të përditshëm'),
('Hatchback', 'Makina kompakte dhe ekonomike');


-- --------------------------------------------------------
-- INSERT CARS
-- --------------------------------------------------------
-- Supersportive (5 makina) me km_limit_per_day dhe contact_phone
INSERT INTO cars (category_id, car_name, car_description, author, contact_phone, image_url, price_per_day, tags, published_date, km_limit_per_day)
VALUES
(1, 'Porsche 911 STO', 'Super sportive luksoze dhe e shpejtë', 1, '123456789', 'porsche_911.png', 480.00, 'manual,luxury,sports', '2025-10-04 12:00:00', 70),
(1, 'Ferrari Pista 488 GTS', 'Super sportive me performancë të lartë dhe dizajn luksoz', 1, '123456789', 'ferrari_pista_488_gts.png', 500.00, 'automatic,luxury,sports', '2025-10-04 12:00:00', 100),
(1, 'Lamborghini Huracan', 'Super sport i shpejtë dhe luksoz', 2, '987654321', 'lamborghini_huracan.png', 480.00, 'automatic,luxury,sports', '2025-10-04 12:00:00', 100),
(1, 'Audi R8', 'Super sportive e fuqishme me motor V10', 2, '987654321', 'audi_r8.png', 470.00, 'automatic,luxury,sports', '2025-10-04 12:00:00', 100),
(1, 'Bentley Continental GT', 'Super sportive luksoze për udhëtime', 1, '123456789', 'bentley_continental.png', 450.00, 'automatic,luxury,sports', '2025-10-04 12:00:00', 100);

-- SUV (5 makina) pa limit km
INSERT INTO cars (category_id, car_name, car_description, author, contact_phone, image_url, price_per_day, tags, published_date)
VALUES
(2, 'Mercedes G-Class', 'SUV luksoz dhe i fuqishëm', 1, '123456789', 'g_class.png', 200.00, 'automatic,luxury,diesel', '2025-10-04 12:00:00'),
(2, 'BMW X6', 'SUV sportiv dhe komod', 1, '123456789', 'x6.png', 180.00, 'automatic,luxury,diesel', '2025-10-04 12:00:00'),
(2, 'Audi Q7', 'SUV luksoz dhe i rehatshëm', 2, '987654321', 'audi_q7.png', 190.00, 'automatic,luxury,diesel', '2025-10-04 12:00:00'),
(2, 'Mercedes GLE', 'SUV komod dhe modern', 2, '987654321', 'gle.png', 170.00, 'automatic,luxury,diesel', '2025-10-04 12:00:00'),
(2, 'Range Rover', 'SUV luksoz për udhëtime dhe off-road', 1, '123456789', 'range_rover.png', 210.00, 'automatic,luxury,diesel', '2025-10-04 12:00:00');

-- Luxury (3 makina) me km_limit_per_day dhe contact_phone
INSERT INTO cars (category_id, car_name, car_description, author, contact_phone, image_url, price_per_day, tags, published_date, km_limit_per_day)
VALUES
(3, 'Mercedes S-Class', 'Sedan premium luksoz me komoditet maksimal', 1, '123456789', 'mercedes_s_class.png', 150.00, 'automatic,luxury', '2025-10-04 12:00:00', 200),
(3, 'BMW 7 Series', 'Sedan luksoz për biznes dhe udhëtime', 2, '987654321', 'bmw_7_series.png', 140.00, 'automatic,luxury', '2025-10-04 12:00:00', 200),
(3, 'Audi A8', 'Sedan luksoz premium për komoditet', 1, '123456789', 'audi_a8.png', 145.00, 'automatic,luxury', '2025-10-04 12:00:00', 200);

-- Sedan (3 makina) pa limit km
INSERT INTO cars (category_id, car_name, car_description, author, contact_phone, image_url, price_per_day, tags, published_date)
VALUES
(4, 'BMW 3 Series', 'Sedan luksoz dhe i rehatshëm', 1, '123456789', 'bmw_3_series.png', 70.00, 'automatic,petrol', '2025-10-04 12:00:00'),
(4, 'Mercedes C-Class', 'Sedan premium për biznes', 2, '987654321', 'c_class.png', 75.00, 'automatic,petrol', '2025-10-04 12:00:00'),
(4, 'Audi A6', 'Sedan luksoz dhe i rehatshëm', 1, '123456789', 'audi_a6.png', 80.00, 'automatic,petrol', '2025-10-04 12:00:00');

-- Hatchback (3 makina) pa limit km
INSERT INTO cars (category_id, car_name, car_description, author, contact_phone, image_url, price_per_day, tags, published_date)
VALUES
(5, 'Audi RS3', 'Hatchback sportiv me performancë të lartë', 1, '123456789', 'audi_rs3.png', 90.00, 'automatic,luxury,sports', '2025-10-04 12:00:00'),
(5, 'Volkswagen Golf 7', 'Hatchback ekonomik dhe i besueshëm', 2, '987654321', 'golf7.png', 60.00, 'automatic,petrol', '2025-10-04 12:00:00'),
(5, 'Volkswagen Golf 8', 'Hatchback modern dhe komod', 1, '123456789', 'golf8.png', 65.00, 'automatic,petrol', '2025-10-04 12:00:00');