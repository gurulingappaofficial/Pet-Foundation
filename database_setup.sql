-- Bharat Pets Foundation Database Setup
-- This SQL script creates the necessary database and tables for the Indian pet foundation website

-- Create database
CREATE DATABASE IF NOT EXISTS bharat_pets_foundation;
USE bharat_pets_foundation;

-- Donations table
CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id VARCHAR(50) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    donation_type ENUM('one_time', 'monthly') NOT NULL,
    payment_method ENUM('upi', 'card', 'netbanking') NOT NULL,
    status ENUM('pending', 'completed', 'failed', 'cancelled') DEFAULT 'pending',
    payment_reference VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Rescue centres table
CREATE TABLE IF NOT EXISTS rescue_centres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(255),
    website VARCHAR(255),
    description TEXT,
    established_year YEAR,
    capacity INT,
    current_animals INT,
    types_of_animals TEXT,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Success stories table
CREATE TABLE IF NOT EXISTS success_stories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    animal_name VARCHAR(100) NOT NULL,
    animal_type VARCHAR(50) NOT NULL,
    story TEXT NOT NULL,
    before_image VARCHAR(255),
    after_image VARCHAR(255),
    rescue_date DATE,
    adoption_date DATE,
    rescue_centre_id INT,
    adopter_name VARCHAR(255),
    location VARCHAR(255),
    featured BOOLEAN DEFAULT FALSE,
    status ENUM('published', 'draft') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rescue_centre_id) REFERENCES rescue_centres(id) ON DELETE SET NULL
);

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME,
    location VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    organizer_name VARCHAR(255),
    organizer_phone VARCHAR(15),
    organizer_email VARCHAR(255),
    max_participants INT,
    registration_fee DECIMAL(10,2) DEFAULT 0,
    event_type ENUM('fundraising', 'adoption_drive', 'awareness_campaign', 'volunteer_meet', 'other') NOT NULL,
    image VARCHAR(255),
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Volunteers table
CREATE TABLE IF NOT EXISTS volunteers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    date_of_birth DATE,
    occupation VARCHAR(255),
    skills TEXT,
    availability TEXT,
    volunteer_type ENUM('animal_care', 'administrative', 'fundraising', 'events', 'medical', 'other') NOT NULL,
    experience TEXT,
    emergency_contact_name VARCHAR(255),
    emergency_contact_phone VARCHAR(15),
    status ENUM('pending', 'approved', 'active', 'inactive') DEFAULT 'pending',
    background_check_completed BOOLEAN DEFAULT FALSE,
    joined_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_active TIMESTAMP
);

-- Newsletter subscribers table
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    first_name VARCHAR(100),
    subscription_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'unsubscribed') DEFAULT 'active',
    preferences JSON
);

-- Contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    message_type ENUM('general', 'adoption', 'volunteer', 'donation', 'complaint', 'other') DEFAULT 'general',
    status ENUM('new', 'read', 'responded', 'closed') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Adoption applications table
CREATE TABLE IF NOT EXISTS adoption_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    housing_type ENUM('apartment', 'house', 'farm', 'other') NOT NULL,
    has_yard BOOLEAN DEFAULT FALSE,
    yard_fenced BOOLEAN DEFAULT FALSE,
    other_pets BOOLEAN DEFAULT FALSE,
    other_pets_details TEXT,
    children BOOLEAN DEFAULT FALSE,
    children_ages TEXT,
    experience_with_pets TEXT,
    reason_for_adoption TEXT NOT NULL,
    preferred_animal_type VARCHAR(100),
    preferred_animal_age VARCHAR(50),
    can_afford_care BOOLEAN DEFAULT FALSE,
    willing_to_vaccinate BOOLEAN DEFAULT FALSE,
    willing_to_sterilize BOOLEAN DEFAULT FALSE,
    references TEXT,
    status ENUM('pending', 'under_review', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT
);

-- Shop products table
CREATE TABLE IF NOT EXISTS shop_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image VARCHAR(255),
    stock_quantity INT DEFAULT 0,
    weight DECIMAL(8,2),
    dimensions VARCHAR(100),
    materials TEXT,
    care_instructions TEXT,
    featured BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive', 'out_of_stock') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(15) NOT NULL,
    shipping_address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_cost DECIMAL(10,2) DEFAULT 0,
    payment_method ENUM('upi', 'card', 'netbanking', 'cod') NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    tracking_number VARCHAR(100),
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    shipped_date TIMESTAMP NULL,
    delivered_date TIMESTAMP NULL
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price_per_unit DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES shop_products(id) ON DELETE RESTRICT
);

-- Insert sample data for rescue centres
INSERT INTO rescue_centres (name, address, city, state, pincode, phone, email, description, capacity, current_animals, types_of_animals) VALUES
('Mumbai Animal Rescue Foundation', '123, SV Road, Bandra West', 'Mumbai', 'Maharashtra', '400050', '022-26456789', 'mumbai@bharatpets.org', 'Leading animal rescue centre in Mumbai providing shelter and medical care to abandoned animals', 150, 120, 'Dogs, Cats, Birds'),
('Delhi Pet Shelter', '456, Nehru Place', 'New Delhi', 'Delhi', '110019', '011-41234567', 'delhi@bharatpets.org', 'Dedicated to rescuing and rehoming pets in the National Capital Region', 100, 85, 'Dogs, Cats'),
('Bangalore Animal Welfare', '789, MG Road', 'Bangalore', 'Karnataka', '560001', '080-25567890', 'bangalore@bharatpets.org', 'Comprehensive animal welfare services including rescue, treatment, and adoption', 200, 165, 'Dogs, Cats, Rabbits, Birds');

-- Insert sample success stories
INSERT INTO success_stories (title, animal_name, animal_type, story, rescue_date, adoption_date, rescue_centre_id, adopter_name, location, featured) VALUES
('Rocky\'s Journey Home', 'Rocky', 'Dog', 'Rocky was found abandoned on the streets of Mumbai, malnourished and scared. After months of care and rehabilitation, he transformed into a healthy, happy dog. Today, he lives with a loving family in Pune who adopted him through our foundation.', '2024-01-15', '2024-04-20', 1, 'Rahul Sharma', 'Pune, Maharashtra', TRUE),
('Mittu Gets a New Voice', 'Mittu', 'Parrot', 'This beautiful parrot was rescued from illegal wildlife trade. After rehabilitation, Mittu now helps educate children about wildlife conservation in schools across Bangalore.', '2024-02-10', '2024-03-15', 3, 'School Education Program', 'Bangalore, Karnataka', TRUE),
('Luna the Healer', 'Luna', 'Dog', 'Luna was trained as a therapy dog and now provides comfort to patients in Bangalore hospitals, showing the healing power of animal companionship.', '2023-11-20', '2024-01-10', 3, 'Hospital Therapy Program', 'Bangalore, Karnataka', FALSE);

-- Insert sample shop products
INSERT INTO shop_products (name, description, price, category, stock_quantity, featured) VALUES
('Pet Food Bowl Set', 'Set of 2 stainless steel pet food bowls, perfect for dogs and cats. Dishwasher safe and durable.', 499.00, 'Accessories', 50, TRUE),
('Pet Toy Bundle', 'Collection of 5 different pet toys including balls, ropes, and chew toys. Keeps your pet entertained for hours.', 799.00, 'Toys', 35, TRUE),
('Pet Grooming Kit', 'Complete grooming kit with brush, comb, nail clippers, and shampoo. Essential for pet care.', 1299.00, 'Grooming', 25, FALSE),
('Pet Bed Medium', 'Comfortable and washable pet bed suitable for medium-sized dogs and cats. Orthopedic foam support.', 1899.00, 'Furniture', 20, TRUE),
('Pet Carrier Bag', 'Airline approved pet carrier with ventilation and comfortable padding. Perfect for travel.', 2499.00, 'Travel', 15, FALSE);

-- Insert sample events
INSERT INTO events (title, description, event_date, event_time, location, city, state, organizer_name, organizer_phone, organizer_email, max_participants, registration_fee, event_type) VALUES
('Pet Adoption Drive Mumbai', 'Join us for our monthly pet adoption drive. Meet adorable pets looking for their forever homes.', '2024-12-15', '10:00:00', 'Bandra Reclamation', 'Mumbai', 'Maharashtra', 'Mumbai Animal Rescue', '022-26456789', 'mumbai@bharatpets.org', 200, 0.00, 'adoption_drive'),
('Fundraising Gala Delhi', 'Annual fundraising gala to support our rescue operations across India. Join us for an evening of compassion and giving.', '2024-12-20', '18:00:00', 'Taj Palace Hotel', 'New Delhi', 'Delhi', 'Delhi Pet Shelter', '011-41234567', 'delhi@bharatpets.org', 300, 2000.00, 'fundraising'),
('Pet Health Camp Bangalore', 'Free pet health check-up camp including vaccinations, deworming, and basic health consultations.', '2024-12-10', '09:00:00', 'Cubbon Park', 'Bangalore', 'Karnataka', 'Bangalore Animal Welfare', '080-25567890', 'bangalore@bharatpets.org', 150, 0.00, 'awareness_campaign');

-- Create indexes for better performance
CREATE INDEX idx_donations_email ON donations(email);
CREATE INDEX idx_donations_status ON donations(status);
CREATE INDEX idx_donations_date ON donations(created_at);
CREATE INDEX idx_rescue_centres_city ON rescue_centres(city);
CREATE INDEX idx_rescue_centres_state ON rescue_centres(state);
CREATE INDEX idx_success_stories_featured ON success_stories(featured);
CREATE INDEX idx_events_date ON events(event_date);
CREATE INDEX idx_events_status ON events(status);
CREATE INDEX idx_volunteers_status ON volunteers(status);
CREATE INDEX idx_orders_status ON orders(order_status);
CREATE INDEX idx_orders_date ON orders(order_date);

-- Create view for donation statistics
CREATE VIEW donation_stats AS
SELECT 
    COUNT(*) as total_donations,
    SUM(amount) as total_amount,
    AVG(amount) as average_amount,
    donation_type,
    DATE(created_at) as donation_date,
    MONTH(created_at) as donation_month,
    YEAR(created_at) as donation_year
FROM donations 
WHERE status = 'completed'
GROUP BY donation_type, DATE(created_at), MONTH(created_at), YEAR(created_at);

-- Create view for rescue centre statistics
CREATE VIEW rescue_centre_stats AS
SELECT 
    rc.name,
    rc.city,
    rc.state,
    rc.capacity,
    rc.current_animals,
    (rc.capacity - rc.current_animals) as available_space,
    ROUND((rc.current_animals / rc.capacity) * 100, 2) as occupancy_percentage
FROM rescue_centres rc
WHERE rc.status = 'active';

-- Set foreign key constraints
ALTER TABLE donations ADD CONSTRAINT chk_amount CHECK (amount >= 100);
ALTER TABLE rescue_centres ADD CONSTRAINT chk_capacity CHECK (capacity > 0);
ALTER TABLE rescue_centres ADD CONSTRAINT chk_current_animals CHECK (current_animals >= 0 AND current_animals <= capacity);
ALTER TABLE shop_products ADD CONSTRAINT chk_price CHECK (price > 0);
ALTER TABLE shop_products ADD CONSTRAINT chk_stock CHECK (stock_quantity >= 0);

-- Create stored procedure for monthly donation report
DELIMITER //
CREATE PROCEDURE GetMonthlyDonationReport(IN target_month INT, IN target_year INT)
BEGIN
    SELECT 
        donation_type,
        COUNT(*) as number_of_donations,
        SUM(amount) as total_amount,
        AVG(amount) as average_donation
    FROM donations 
    WHERE MONTH(created_at) = target_month 
    AND YEAR(created_at) = target_year
    AND status = 'completed'
    GROUP BY donation_type;
END //
DELIMITER ;

-- Create trigger for updating rescue centre statistics
DELIMITER //
CREATE TRIGGER after_rescue_centre_update
BEFORE UPDATE ON rescue_centres
FOR EACH ROW
BEGIN
    IF NEW.current_animals > NEW.capacity THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Current animals cannot exceed capacity';
    END IF;
END //
DELIMITER ;

-- Sample data for testing donations
INSERT INTO donations (transaction_id, first_name, last_name, email, phone, address, city, state, pincode, amount, donation_type, payment_method, status) VALUES
('BPF2024112001', 'Ramesh', 'Kumar', 'ramesh.kumar@email.com', '9876543210', '123, MG Road', 'Bangalore', 'Karnataka', '560001', 1000.00, 'one_time', 'upi', 'completed'),
('BPF2024112002', 'Priya', 'Sharma', 'priya.sharma@email.com', '9876543211', '456, SV Road', 'Mumbai', 'Maharashtra', '400050', 500.00, 'monthly', 'card', 'completed'),
('BPF2024112003', 'Amit', 'Patel', 'amit.patel@email.com', '9876543212', '789, Nehru Place', 'New Delhi', 'Delhi', '110019', 2000.00, 'one_time', 'netbanking', 'pending');

-- Output completion message
SELECT 'Database setup completed successfully!' as message;
