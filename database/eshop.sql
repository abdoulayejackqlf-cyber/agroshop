-- ============================================================
-- Base de données : AgriShop - Boutique de Produits Agricoles
-- Exporté pour phpMyAdmin | Auteur : [Votre Prénom NOM]
-- ============================================================

CREATE DATABASE IF NOT EXISTS agrishop
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE agrishop;

-- ----------------------
-- Table : users
-- ----------------------
CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    email       VARCHAR(100) UNIQUE NOT NULL,
    password    VARCHAR(255) NOT NULL,
    is_admin    TINYINT(1) DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------
-- Table : categories
-- ----------------------
CREATE TABLE categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    description TEXT
);

-- ----------------------
-- Table : products
-- ----------------------
CREATE TABLE products (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(100) NOT NULL,
    prix         DECIMAL(10,2) NOT NULL,
    image        VARCHAR(255),
    description  TEXT,
    categorie_id INT,
    stock        INT DEFAULT 0,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ----------------------
-- Table : orders
-- ----------------------
CREATE TABLE orders (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    adresse    VARCHAR(255) NOT NULL,
    telephone  VARCHAR(30) DEFAULT NULL,
    statut     ENUM('En attente','Validée','Annulée') DEFAULT 'En attente',
    total      DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ----------------------
-- Table : order_details
-- ----------------------
CREATE TABLE order_details (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    order_id      INT NOT NULL,
    product_id    INT NOT NULL,
    quantite      INT NOT NULL DEFAULT 1,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ============================================================
-- Données d'exemple
-- ============================================================

-- Utilisateurs (mots de passe hachés avec password_hash en PHP)
-- client@agrishop.sn  → motdepasse : client123
-- admin@agrishop.sn   → motdepasse : admin123
INSERT INTO users (nom, email, password, is_admin) VALUES
('Moussa Diallo',  'client@agrishop.sn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Adminstrateur',  'admin@agrishop.sn',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Catégories
INSERT INTO categories (nom, description) VALUES
('Céréales',       'Mil, maïs, sorgho, riz et autres céréales locales'),
('Légumes',        'Tomates, oignons, choux, carottes et légumes frais'),
('Fruits',         'Mangues, papayes, pastèques et fruits de saison'),
('Légumineuses',   'Arachides, niébé, soja et autres légumineuses'),
('Épices & Condiments', 'Poivre, piment, ail et condiments naturels');

-- Produits
INSERT INTO products (nom, prix, image, description, categorie_id, stock) VALUES
('Mil Local (sac 25kg)',     8500.00,  'assets/images/mil.jpg',      'Mil sélectionné, récolte de la saison. Idéal pour le thiébou déné et le couscous.', 1, 50),
('Maïs Jaune (sac 50kg)',   12000.00, 'assets/images/mais.jpg',     'Maïs jaune de qualité supérieure, séché naturellement au soleil.', 1, 30),
('Riz Parfumé (sac 25kg)',  18500.00, 'assets/images/riz.jpg',      'Riz parfumé produit localement dans la vallée du fleuve Sénégal.', 1, 40),
('Tomates Fraîches (5kg)',   2500.00, 'assets/images/tomates.jpg',  'Tomates fraîches de Casamance, gorgées de soleil et de saveur.', 2, 100),
('Oignons (filet 10kg)',     3500.00, 'assets/images/oignons.jpg',  'Oignons rouges et violets de Niayes, goût intense et conservation longue.', 2, 80),
('Mangues Boucodiène (kg)',  1500.00, 'assets/images/mangues.jpg',  'Mangues Boucodiène, la reine des mangues sénégalaises. Juteuses et sucrées.', 3, 60),
('Arachides Décortiquées (2kg)', 4000.00, 'assets/images/arachides.jpg', 'Arachides grillées à sec, sans huile ajoutée. Parfaites pour la sauce.', 4, 120),
('Piment Séché (sachet)',    1200.00, 'assets/images/piment.jpg',   'Piment habanero séché et moulu, fort et aromatique.', 5, 200),
('Pastèque de Kaolack (pce)',2000.00, 'assets/images/pasteque.jpg', 'Pastèque sucrée de la région de Kaolack, fraîche et désaltérante.', 3, 45),
('Niébé Local (sac 5kg)',    5500.00, 'assets/images/niebe.jpg',    'Haricot niébé triés à la main, sans impuretés. Idéal pour le thiébou niébé.', 4, 70);
