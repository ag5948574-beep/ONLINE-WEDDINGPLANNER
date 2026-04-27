CREATE DATABASE IF NOT EXISTS wedding_planner;
USE wedding_planner;

CREATE TABLE roles (
role_id INT AUTO_INCREMENT PRIMARY KEY,
role_title VARCHAR(30) NOT NULL,
role_description VARCHAR(255)
);

CREATE TABLE users (
user_id INT AUTO_INCREMENT PRIMARY KEY,
user_name VARCHAR(100) NOT NULL,
user_password VARCHAR(255) NOT NULL,
user_mobile VARCHAR(15),
user_email VARCHAR(100) UNIQUE NOT NULL,
user_address VARCHAR(255),
user_dob DATE,
user_role_id INT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (user_role_id) REFERENCES roles(role_id)
);

CREATE TABLE venues (
venue_id INT AUTO_INCREMENT PRIMARY KEY,
venue_name VARCHAR(100) NOT NULL,
venue_description TEXT,
venue_type VARCHAR(50),
venue_address VARCHAR(255),
venue_price DECIMAL(10,2) DEFAULT 0.00
);

CREATE TABLE planners (
planner_id INT AUTO_INCREMENT PRIMARY KEY,
planner_name VARCHAR(100) NOT NULL,
planner_mobile VARCHAR(15),
planner_email VARCHAR(100),
planner_user_name VARCHAR(50),
planner_password VARCHAR(255),
planner_address VARCHAR(255)
);

CREATE TABLE weddings (
wedding_id INT AUTO_INCREMENT PRIMARY KEY,
wedding_name VARCHAR(100) NOT NULL,
wedding_type VARCHAR(50),
wedding_description TEXT
);

CREATE TABLE bookings (
booking_id INT AUTO_INCREMENT PRIMARY KEY,
booking_user_id INT NOT NULL,
booking_venue_id INT NOT NULL,
booking_title VARCHAR(100) NOT NULL,
booking_type VARCHAR(50),
booking_date DATE NOT NULL,
booking_description TEXT,
booking_status VARCHAR(30) DEFAULT 'Pending',
FOREIGN KEY (booking_user_id) REFERENCES users(user_id),
FOREIGN KEY (booking_venue_id) REFERENCES venues(venue_id)
);

CREATE TABLE packages (
package_id INT AUTO_INCREMENT PRIMARY KEY,
package_planner_id INT,
package_name VARCHAR(100) NOT NULL,
package_amount DECIMAL(10,2) DEFAULT 0.00,
package_total DECIMAL(10,2) DEFAULT 0.00,
package_type VARCHAR(50),
package_description TEXT,
FOREIGN KEY (package_planner_id) REFERENCES planners(planner_id)
);

CREATE TABLE payments (
payment_id INT AUTO_INCREMENT PRIMARY KEY,
payment_user_id INT NOT NULL,
payment_date DATE NOT NULL,
payment_amount DECIMAL(10,2) NOT NULL,
payment_method VARCHAR(30) DEFAULT 'Online',
FOREIGN KEY (payment_user_id) REFERENCES users(user_id)
);

CREATE TABLE blogs (
blog_id INT AUTO_INCREMENT PRIMARY KEY,
blog_user_id INT,
blog_title VARCHAR(100) NOT NULL,
blog_type VARCHAR(50),
blog_content TEXT,
blog_description TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (blog_user_id) REFERENCES users(user_id)
);

INSERT INTO roles (role_title, role_description) VALUES
('Admin', 'System administrator'),
('Customer', 'Regular customer');

INSERT INTO users (user_name, user_password, user_mobile, user_email, user_address, user_dob, user_role_id) VALUES
('Admin', '$2y$10$5J6S93tptXo6.f6ttt4Z4ukQKM57bZSC8tx.x7rTM6VLQY56q0fdm', '9999999999', 'admin@weddingplanner.com', 'Delhi', '2000-01-01', 1);
-- Default admin password: admin123

INSERT INTO venues (venue_name, venue_description, venue_type, venue_address, venue_price) VALUES
('Royal Palace', 'Luxury wedding hall with decoration support', 'Indoor', 'Delhi', 150000),
('Garden Bliss', 'Open lawn for wedding and reception', 'Outdoor', 'Noida', 120000),
('Banquet Grand', 'Premium banquet with AC hall', 'Banquet', 'Gurugram', 180000);
