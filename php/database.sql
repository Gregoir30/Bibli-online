-- Création de la base de données
CREATE DATABASE IF NOT EXISTS bibliotheque_online;
USE bibliotheque_online;

-- Table des livres
CREATE TABLE IF NOT EXISTS livres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(100) NOT NULL,
    auteur VARCHAR(100) NOT NULL,
    description TEXT,
    maison_edition VARCHAR(100),
    nombre_exemplaire INT DEFAULT 1,
    disponible INT DEFAULT 1,
    image VARCHAR(255),
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des lecteurs
CREATE TABLE IF NOT EXISTS lecteurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'user', -- Ajout de la colonne role
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table liste de lecture
CREATE TABLE IF NOT EXISTS liste_lecture (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_livre INT,
    id_lecteur INT,
    date_emprunt DATE DEFAULT CURRENT_TIMESTAMP(),
    date_retour DATE,
    FOREIGN KEY (id_livre) REFERENCES livres(id) ON DELETE CASCADE,
    FOREIGN KEY (id_lecteur) REFERENCES lecteurs(id) ON DELETE CASCADE
);

-- Table users
-- CREATE TABLE IF NOT EXISTS users (
--     id INT PRIMARY KEY AUTO_INCREMENT,
--     nom VARCHAR(100) NOT NULL,
--     prenom VARCHAR(100) NOT NULL,
--     email VARCHAR(100) UNIQUE NOT NULL,
--     mot_de_passe VARCHAR(255) NOT NULL,
--     date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
-- );

-- Insertion de données de test - Livres
INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire) VALUES
('Le Petit Prince', 'Antoine de Saint-Exupéry', 'Un conte poétique et philosophique qui suit les aventures d\'un jeune prince visitant diverses planètes.', 'Gallimard', 5),
('Les Misérables', 'Victor Hugo', 'Roman historique français qui explore la nature de la justice, de l\'amour et de la rédemption.', 'Larousse', 3),
('L\'Étranger', 'Albert Camus', 'Roman philosophique sur l\'absurde de la vie et la condition humaine.', 'Gallimard', 4),
('Madame Bovary', 'Gustave Flaubert', 'Roman réaliste du XIXe siècle critiquant la bourgeoisie provinciale.', 'Flammarion', 2),
('Le Comte de Monte-Cristo', 'Alexandre Dumas', 'Roman d\'aventures sur la vengeance et la justice.', 'Le Livre de Poche', 6),
('Les Fleurs du Mal', 'Charles Baudelaire', 'Recueil de poèmes explorant la beauté dans la décadence.', 'Pocket', 3),
('Germinal', 'Émile Zola', 'Roman naturaliste sur les conditions des mineurs dans le nord de la France.', 'LGF', 4),
('Candide', 'Voltaire', 'Conte philosophique satirique critiquant l\'optimisme de Leibniz.', 'Folio', 5),
('Le Rouge et le Noir', 'Stendhal', 'Roman réaliste explorant l’ambition et la passion amoureuse.', 'Gallimard', 3),
('Notre-Dame de Paris', 'Victor Hugo', 'Roman historique et gothique centré sur la cathédrale et ses personnages.', 'Hachette', 4);

-- Insertion de données de test - Lecteurs (mot de passe hashé pour test : 'password123')
INSERT INTO lecteurs (nom, prenom, email, mot_de_passe, role) VALUES
('Dupont', 'Jean', 'jean.dupont@email.com', SHA2('password123', 256), 'admin'), -- Premier utilisateur est admin
('Martin', 'Sophie', 'sophie.martin@email.com', SHA2('password123', 256), 'user'),
('Dubois', 'Pierre', 'pierre.dubois@email.com', SHA2('password123', 256), 'user'),
('Laurent', 'Marie', 'marie.laurent@email.com', SHA2('password123', 256), 'user'),
('Bernard', 'Luc', 'luc.bernard@email.com', SHA2('password123', 256), 'user');

-- Insertion de données de test - Liste de lecture (emprunts)
INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt, date_retour) VALUES
(1, 1, '2024-01-15', '2024-01-30'),
(3, 1, '2024-01-20', '2024-02-05'),
(5, 2, '2024-02-01', '2024-02-20'),
(2, 3, '2024-02-10', NULL),
(4, 4, '2024-03-01', NULL),
(6, 1, '2024-03-05', NULL),
(7, 2, '2024-03-10', '2024-03-25'),
(8, 3, '2024-03-15', NULL),
(9, 4, '2024-03-20', NULL),
(10, 5, '2024-03-25', NULL);

-- Index pour optimiser les recherches
CREATE INDEX idx_livres_titre ON livres(titre);
CREATE INDEX idx_lecteurs_email ON lecteurs(email);