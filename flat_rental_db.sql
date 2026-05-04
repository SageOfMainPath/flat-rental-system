-- DATABASE + TABLES
CREATE DATABASE IF NOT EXISTS flat_rental_db;
USE flat_rental_db;

DROP TABLE IF EXISTS Has;
DROP TABLE IF EXISTS Cost;
DROP TABLE IF EXISTS Application;
DROP TABLE IF EXISTS User;
DROP TABLE IF EXISTS Review;
DROP TABLE IF EXISTS Advertisement;
DROP TABLE IF EXISTS Type_of_Apartments;

CREATE TABLE Advertisement (
  A_ID INT AUTO_INCREMENT PRIMARY KEY,
  Title VARCHAR(255) NOT NULL,
  Location VARCHAR(255) NOT NULL,
  Description TEXT,
  Date_of_Post DATE NOT NULL,
  Rent_per_month DECIMAL(10,2) NOT NULL,
  Advance_Payment DECIMAL(10,2) NOT NULL
);

CREATE TABLE Review (
  Review_ID INT AUTO_INCREMENT PRIMARY KEY,
  Rating INT CHECK (Rating BETWEEN 1 AND 5),
  Review_text TEXT,
  Review_Image VARCHAR(255)
);

CREATE TABLE User (
  User_ID INT AUTO_INCREMENT PRIMARY KEY,
  A_ID INT NULL,
  Name VARCHAR(255) NOT NULL,
  Address TEXT,
  Phone VARCHAR(20),
  Role VARCHAR(50),
  Email_ID VARCHAR(255) UNIQUE NOT NULL,
  Password VARCHAR(255) NOT NULL,
  Review_ID INT NULL,
  FOREIGN KEY (A_ID) REFERENCES Advertisement(A_ID) ON DELETE SET NULL,
  FOREIGN KEY (Review_ID) REFERENCES Review(Review_ID) ON DELETE SET NULL
);

CREATE TABLE Application (
  App_ID INT AUTO_INCREMENT PRIMARY KEY,
  User_ID INT,
  A_ID INT,
  Date DATE NOT NULL,
  Status VARCHAR(50),
  Advance DECIMAL(10,2),
  FOREIGN KEY (User_ID) REFERENCES User(User_ID) ON DELETE CASCADE,
  FOREIGN KEY (A_ID) REFERENCES Advertisement(A_ID) ON DELETE CASCADE
);

CREATE TABLE Type_of_Apartments (
  Type_ID INT AUTO_INCREMENT PRIMARY KEY,
  Type_Name VARCHAR(255) NOT NULL,
  Facilities TEXT,
  Description TEXT,
  Surrounding TEXT,
  Image VARCHAR(255)
);

CREATE TABLE Cost (
  C_ID INT AUTO_INCREMENT PRIMARY KEY,
  A_ID INT,
  Rent_per_month DECIMAL(10,2) NOT NULL,
  Advance_payment DECIMAL(10,2) NOT NULL,
  Service_method VARCHAR(255),
  Estimated_cost DECIMAL(10,2),
  FOREIGN KEY (A_ID) REFERENCES Advertisement(A_ID) ON DELETE CASCADE
);

CREATE TABLE Has (
  Review_ID INT,
  A_ID INT,
  PRIMARY KEY (Review_ID, A_ID),
  FOREIGN KEY (Review_ID) REFERENCES Review(Review_ID) ON DELETE CASCADE,
  FOREIGN KEY (A_ID) REFERENCES Advertisement(A_ID) ON DELETE CASCADE
);

-- SAMPLE DATA
INSERT INTO Advertisement (Title, Location, Description, Date_of_Post, Rent_per_month, Advance_Payment) VALUES
('Sunny 2BHK in Dhanmondi', 'Dhanmondi, Dhaka', 'Spacious flat near lake', '2025-11-10', 25000.00, 50000.00),
('Modern Flat in Banani',   'Banani, Dhaka',    'Luxury flat with gym access', '2025-10-25', 40000.00, 80000.00),
('Family Flat in Mirpur',   'Mirpur-10, Dhaka', 'Ideal for small family', '2025-10-30', 20000.00, 40000.00),
('Compact Studio',          'Uttara Sector 4, Dhaka', 'Perfect for bachelors', '2025-11-01', 15000.00, 30000.00),
('3BHK in Gulshan',         'Gulshan-2, Dhaka', 'Elegant apartment with security', '2025-11-02', 60000.00, 120000.00);

INSERT INTO Review (Rating, Review_text, Review_Image) VALUES
(5, 'Excellent location and friendly owner', 'review101.jpg'),
(4, 'Clean flat with all facilities', 'review102.jpg'),
(5, 'Very spacious and airy', 'review103.jpg'),
(3, 'Good but needs renovation', 'review104.jpg'),
(5, 'Perfect for family living', 'review105.jpg');

INSERT INTO User (Name, Address, Phone, Role, Email_ID, Password) VALUES
('Vendor User', 'Gulshan, Dhaka', '01710000001', 'Vendor', 'vendor@example.com', 'pass123'),
('Tenant User', 'Mirpur, Dhaka',  '01710000002', 'Tenant', 'tenant@example.com', 'pass123');

INSERT INTO Type_of_Apartments (Type_Name, Facilities, Description, Surrounding, Image) VALUES
('Multistoreyed', 'Lift, Generator, Security', 'Modern apartment with all amenities', 'Hospital, Mall, Pond', 'type301.jpg'),
('Studio',        'Single room, Balcony',      'Small apartment ideal for singles',   'Restaurant, Gym',      'type302.jpg'),
('Family Flat',   '3 Bedrooms, Parking',       'Designed for family living',          'Mosque, Park',         'type304.jpg'),
('Luxury Flat',   'AC, Lift, Security',        'Premium apartment with all facilities','Mall, Lake',          'type306.jpg');

INSERT INTO Cost (A_ID, Rent_per_month, Advance_payment, Service_method, Estimated_cost) VALUES
(1, 25000.00, 50000.00, 'Monthly bank transfer', 80000.00),
(2, 40000.00, 80000.00, 'Cash', 120000.00),
(3, 20000.00, 40000.00, 'Mobile banking', 60000.00),
(4, 15000.00, 30000.00, 'Bkash', 45000.00),
(5, 60000.00, 120000.00, 'Bank transfer', 180000.00);
