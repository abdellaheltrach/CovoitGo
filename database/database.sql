CREATE DATABASE IF NOT EXISTS covoitgo  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE covoitgo;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(250) NOT NULL,
    create_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    driver_id INT NOT NULL,
    city_from VARCHAR(30) NOT NULL,
    city_to VARCHAR(30) NOT NULL,
    trip_date DATE NOT NULL,
    trip_time TIME NOT NULL,
    price DECIMAL(8,2) NOT NULL CHECK (price > 0),
    seats INT NOT NULL CHECK (seats > 0),
    create_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (driver_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    passenger_id INT NOT NULL,
    seats_booked INT NOT NULL CHECK (seats_booked > 0),
    status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    FOREIGN KEY (passenger_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL UNIQUE,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE
);

-- test data (all passwords are: 123456)
INSERT INTO users (id, name, email, phone, password) VALUES
    (1, 'Youssef Amrani', 'youssef@covoitgo.test', '0612345678', '$2y$10$BtdhZtS30s2vs1PtY63rjuc2SVGuC6fkqoOb0SJolkY1GGFkX39Me'),
    (2, 'Salma Idrissi',  'salma@covoitgo.test',   '0623456789', '$2y$10$BtdhZtS30s2vs1PtY63rjuc2SVGuC6fkqoOb0SJolkY1GGFkX39Me'),
    (3, 'Karim Benali',   'karim@covoitgo.test',   '0634567890', '$2y$10$BtdhZtS30s2vs1PtY63rjuc2SVGuC6fkqoOb0SJolkY1GGFkX39Me'),
    (4, 'Nadia Fassi',    'nadia@covoitgo.test',   '0645678901', '$2y$10$BtdhZtS30s2vs1PtY63rjuc2SVGuC6fkqoOb0SJolkY1GGFkX39Me'),
    (5, 'Omar Tazi',      'omar@covoitgo.test',    '0656789012', '$2y$10$BtdhZtS30s2vs1PtY63rjuc2SVGuC6fkqoOb0SJolkY1GGFkX39Me');

INSERT INTO trips (id, driver_id, city_from, city_to, trip_date, trip_time, price, seats) VALUES
    (1, 1, 'Casablanca', 'Marrakech', '2026-12-05', '08:00:00', 80.00, 3),
    (2, 1, 'Casablanca', 'Rabat',     '2026-12-10', '07:30:00', 40.00, 4),
    (3, 4, 'Rabat',      'Tanger',    '2026-12-15', '09:00:00', 70.00, 3),
    (4, 1, 'Casablanca', 'Marrakech', '2026-12-27', '08:30:00', 80.00, 3),
    (5, 4, 'Fes',        'Casablanca','2026-12-28', '14:00:00', 90.00, 4),
    (6, 3, 'Marrakech',  'Agadir',    '2026-12-29', '10:00:00', 100.00, 2),
    (7, 4, 'Rabat',      'Casablanca','2027-01-03', '18:00:00', 40.00, 3);

INSERT INTO reservations (trip_id, passenger_id, seats_booked, status) VALUES
    (1, 2, 2, 'confirmed'),
    (1, 3, 1, 'confirmed'),
    (2, 2, 1, 'confirmed'),
    (3, 5, 1, 'confirmed'),
    (4, 2, 1, 'pending'),
    (4, 5, 2, 'confirmed'),
    (5, 3, 1, 'pending'),
    (6, 2, 1, 'confirmed');

INSERT INTO reviews (reservation_id, rating, comment) VALUES
    (1, 5, 'Very punctual and a clean car.'),
    (2, 4, 'Pleasant trip, thank you!'),
    (4, 5, 'Safe and friendly driver.');

