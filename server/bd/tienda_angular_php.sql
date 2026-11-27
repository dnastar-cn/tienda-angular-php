-- 1. Creación y selección de la base de datos
CREATE DATABASE IF NOT EXISTS tienda_angular_php
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE tienda_angular_php;

-- 2. Creación de la tabla de productos
CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    categoria ENUM('Carta Suelta', 'Sobre', 'Caja de Sobres', 'Elite Trainer Box', 'Lata / Colección', 'Accesorio') NOT NULL,
    expansion VARCHAR(100),
    rareza VARCHAR(50),
    estado ENUM('Nuevo / Sellado', 'Near Mint', 'Lightly Played', 'Moderately Played', 'Graded PSA 10') NOT NULL,
    idioma ENUM('Español', 'Inglés', 'Japonés') NOT NULL DEFAULT 'Español',
    precio DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    fecha_agregado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Inserción de 30 registros de ejemplo
INSERT INTO productos (sku, nombre, categoria, expansion, rareza, estado, idioma, precio, stock) VALUES
-- Cartas Sueltas (Singles)
('PKM-SGL-001', 'Charizard ex (199/165)', 'Carta Suelta', 'Escarlata y Púrpura - 151', 'Special Illustration Rare', 'Near Mint', 'Español', 125.00, 2),
('PKM-SGL-002', 'Umbreon VMAX (215/203)', 'Carta Suelta', 'Cielos Evolutivos', 'Secret Rare (Alt Art)', 'Graded PSA 10', 'Inglés', 950.00, 1),
('PKM-SGL-003', 'Pikachu con Sombrero de Fieltro Gris', 'Carta Suelta', 'Promo Van Gogh Museum', 'Promo', 'Near Mint', 'Inglés', 110.50, 3),
('PKM-SGL-004', 'Mew ex (232/091)', 'Carta Suelta', 'Destinos de Paldea', 'Special Illustration Rare', 'Near Mint', 'Español', 85.00, 4),
('PKM-SGL-005', 'Giratina V (186/196)', 'Carta Suelta', 'Origen Perdido', 'Alternate Art', 'Near Mint', 'Inglés', 340.00, 1),
('PKM-SGL-006', 'Gengar VMAX (271/264)', 'Carta Suelta', 'Golpe Fusión', 'Secret Rare', 'Lightly Played', 'Inglés', 260.00, 1),
('PKM-SGL-007', 'Lugia V (186/195)', 'Carta Suelta', 'Tempestad Plateada', 'Alternate Art', 'Near Mint', 'Español', 155.00, 2),
('PKM-SGL-008', 'Rayquaza VMAX (218/203)', 'Carta Suelta', 'Cielos Evolutivos', 'Secret Rare', 'Near Mint', 'Japonés', 420.00, 1),
('PKM-SGL-009', 'Blastoise ex (200/165)', 'Carta Suelta', 'Escarlata y Púrpura - 151', 'Special Illustration Rare', 'Near Mint', 'Español', 52.00, 5),
('PKM-SGL-010', 'Venusaur ex (198/165)', 'Carta Suelta', 'Escarlata y Púrpura - 151', 'Special Illustration Rare', 'Near Mint', 'Español', 48.50, 4),
('PKM-SGL-011', 'Greninja ex (214/167)', 'Carta Suelta', 'Mascarada Crepuscular', 'Special Illustration Rare', 'Near Mint', 'Español', 210.00, 2),
('PKM-SGL-012', 'Eevee (188/167)', 'Carta Suelta', 'Mascarada Crepuscular', 'Illustration Rare', 'Near Mint', 'Español', 45.00, 6),
('PKM-SGL-013', 'Magikarp (203/193)', 'Carta Suelta', 'Evoluciones en Paldea', 'Illustration Rare', 'Near Mint', 'Inglés', 115.00, 2),
('PKM-SGL-014', 'Charizard Holo Base Set (4/102)', 'Carta Suelta', 'Base Set (1999)', 'Holo Rare', 'Moderately Played', 'Inglés', 290.00, 1),
('PKM-SGL-015', 'Iono / e-Nigma (269/193)', 'Carta Suelta', 'Evoluciones en Paldea', 'Special Illustration Rare', 'Near Mint', 'Español', 62.00, 3),
('PKM-SGL-016', 'Pikachu ex (238/191)', 'Carta Suelta', 'Chispas Fulgurantes', 'Special Illustration Rare', 'Near Mint', 'Español', 180.00, 2),
('PKM-SGL-017', 'Alakazam ex (201/165)', 'Carta Suelta', 'Escarlata y Púrpura - 151', 'Special Illustration Rare', 'Near Mint', 'Español', 38.00, 3),
('PKM-SGL-018', 'Zapdos ex (202/165)', 'Carta Suelta', 'Escarlata y Púrpura - 151', 'Special Illustration Rare', 'Near Mint', 'Inglés', 32.00, 4),
('PKM-SGL-019', 'Invitación de Erika (203/165)', 'Carta Suelta', 'Escarlata y Púrpura - 151', 'Special Illustration Rare', 'Near Mint', 'Español', 55.00, 3),
('PKM-SGL-020', 'Gardevoir ex (245/198)', 'Carta Suelta', 'Escarlata y Púrpura', 'Special Illustration Rare', 'Near Mint', 'Español', 40.00, 3),
('PKM-SGL-021', 'Miraidon ex (244/198)', 'Carta Suelta', 'Escarlata y Púrpura', 'Special Illustration Rare', 'Near Mint', 'Japonés', 35.00, 2),
('PKM-SGL-022', 'Charizard ex (223/197)', 'Carta Suelta', 'Llamas Obsidianas', 'Special Illustration Rare', 'Near Mint', 'Español', 90.00, 2),
('PKM-SGL-023', 'Pikachu VMAX (188/185)', 'Carta Suelta', 'Voltaje Vívido', 'Rainbow Rare', 'Lightly Played', 'Inglés', 160.00, 1),
('PKM-SGL-024', 'Sylveon VMAX (212/203)', 'Carta Suelta', 'Cielos Evolutivos', 'Rainbow Rare', 'Near Mint', 'Inglés', 75.00, 2),
('PKM-SGL-025', 'Espeon VMAX (270/264)', 'Carta Suelta', 'Golpe Fusión', 'Alternate Art', 'Near Mint', 'Inglés', 180.00, 1),
('PKM-SGL-026', 'Dragonite V (192/203)', 'Carta Suelta', 'Cielos Evolutivos', 'Alternate Art', 'Near Mint', 'Español', 140.00, 1),
('PKM-SGL-027', 'Giratina VSTAR (201/196)', 'Carta Suelta', 'Origen Perdido', 'Rainbow Rare', 'Near Mint', 'Inglés', 65.00, 2),
('PKM-SGL-028', 'Mewtwo Holo Base Set (10/102)', 'Carta Suelta', 'Base Set (1999)', 'Holo Rare', 'Moderately Played', 'Inglés', 45.00, 1),
('PKM-SGL-029', 'Blastoise Holo Base Set (2/102)', 'Carta Suelta', 'Base Set (1999)', 'Holo Rare', 'Lightly Played', 'Inglés', 180.00, 1),
('PKM-SGL-030', 'Terapagos ex (170/142)', 'Carta Suelta', 'Corona Estelar', 'Special Illustration Rare', 'Graded PSA 10', 'Español', 220.00, 1);
