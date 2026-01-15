-- Script d'inicialització per a la base de dades de l'hotel
-- PostgreSQL version

-- Eliminar taules si existeixen (ATENCIÓ: això esborrarà totes les dades!)
-- DROP TABLE IF EXISTS Guests;

-- Taula d'Hostes
CREATE TABLE IF NOT EXISTS Guests (
    Id SERIAL PRIMARY KEY,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Phone VARCHAR(20),
    CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserir dades d'exemple a Guests
INSERT INTO Guests (FirstName, LastName, Email, Phone) VALUES
('Anna', 'Garcia', 'anna.garcia@example.com', '612345678'),
('Pere', 'Martínez', 'pere.martinez@example.com', '623456789'),
('Maria', 'López', 'maria.lopez@example.com', '634567890'),
('Joan', 'Sánchez', 'joan.sanchez@example.com', '645678901'),
('Laura', 'Fernández', 'laura.fernandez@example.com', '656789012'),
('Marc', 'Rodríguez', 'marc.rodriguez@example.com', '667890123'),
('Carla', 'Gómez', 'carla.gomez@example.com', '678901234'),
('David', 'Pérez', 'david.perez@example.com', '689012345'),
('Elena', 'Martín', 'elena.martin@example.com', '690123456'),
('Pol', 'Jiménez', 'pol.jimenez@example.com', '601234567');