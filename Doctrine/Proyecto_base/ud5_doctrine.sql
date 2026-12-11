-- Tema 5 · Mapeo objeto-relacional con Doctrine
-- Ejecuta este archivo una vez desde MySQL Workbench, en un esquema de prácticas vacío.
-- Para usar otro esquema, cambia el nombre en CREATE DATABASE y USE.
CREATE DATABASE IF NOT EXISTS doctrine
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE doctrine;

CREATE TABLE equipo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    socios INT NULL,
    fundacion INT NULL,
    ciudad VARCHAR(100) NULL
) ENGINE=InnoDB;

CREATE TABLE jugador (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    edad INT NULL,
    equipo_id INT NULL,
    CONSTRAINT fk_jugador_equipo
        FOREIGN KEY (equipo_id) REFERENCES equipo(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE equipo_bidireccional (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    socios INT NULL,
    fundacion INT NULL,
    ciudad VARCHAR(100) NULL
) ENGINE=InnoDB;

CREATE TABLE jugador_bidireccional (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    edad INT NULL,
    equipo_id INT NULL,
    CONSTRAINT fk_jugadorbi_equipobi
        FOREIGN KEY (equipo_id) REFERENCES equipo_bidireccional(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO equipo (id, nombre, socios, fundacion, ciudad) VALUES
    (1, 'Athletic Club', 45000, 1898, 'Bilbao'),
    (2, 'Real Madrid', 90000, 1902, 'Madrid'),
    (3, 'FC Barcelona', 80000, 1899, 'Barcelona'),
    (4, 'Real Sociedad', 30000, 1909, 'Donostia');

INSERT INTO jugador (id, nombre, edad, equipo_id) VALUES
    (1, 'Iker', 25, 1),
    (2, 'Pepe', 32, 2),
    (3, 'Mikel', 19, 1),
    (4, 'Ander', 35, 3),
    (5, 'Jon', 29, 4),
    (6, 'Raúl', 40, 2);

INSERT INTO equipo_bidireccional (id, nombre, socios, fundacion, ciudad) VALUES
    (1, 'Equipo Bi 1', 10000, 1980, 'Ciudad A'),
    (2, 'Equipo Bi 2', 20000, 1990, 'Ciudad B');

INSERT INTO jugador_bidireccional (id, nombre, edad, equipo_id) VALUES
    (1, 'Jugador A', 21, 1),
    (2, 'Jugador B', 23, 1),
    (3, 'Jugador C', 30, 2),
    (4, 'Jugador D', 27, 2);

SELECT (SELECT COUNT(*) FROM equipo) AS equipos,
       (SELECT COUNT(*) FROM jugador) AS jugadores,
       (SELECT COUNT(*) FROM equipo_bidireccional) AS equipos_bidireccionales,
       (SELECT COUNT(*) FROM jugador_bidireccional) AS jugadores_bidireccionales;

