-- ============================================================
-- ONE TO MANY RELATIONSHIP: One BARBER can have MANY APPOINTMENTS
-- ============================================================

CREATE DATABASE IF NOT EXISTS barbershop_pdo_db;
USE barbershop_pdo_db;

-- TABLE 1: barbers (the "ONE" side)
CREATE TABLE barbers (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    name      VARCHAR(100) NOT NULL,
    specialty VARCHAR(100) NOT NULL,
    contact   VARCHAR(20)  NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- TABLE 2: appointments (the "MANY" side)
CREATE TABLE appointments (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    barber_id        INT          NOT NULL,
    client_name      VARCHAR(100) NOT NULL,
    service          VARCHAR(100) NOT NULL,
    appointment_date DATE         NOT NULL,
    status           ENUM('Pending','Done','Cancelled') DEFAULT 'Pending',
    created_at       DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (barber_id) REFERENCES barbers(id) ON DELETE CASCADE
);
