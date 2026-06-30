DROP DATABASE IF EXISTS bibliotheque;

CREATE DATABASE bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliotheque;

CREATE TABLE auteurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    nationalite VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    isbn VARCHAR(50) UNIQUE,
    annee INT,
    quantite INT DEFAULT 0,
    auteur_id INT,
    categorie_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (auteur_id) REFERENCES auteurs(id) ON DELETE SET NULL,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE emprunts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    livre_id INT NOT NULL,
    nom_emprunteur VARCHAR(100) NOT NULL,
    date_emprunt DATE NOT NULL,
    date_retour DATE,
    statut ENUM('en_cours', 'retourne') DEFAULT 'en_cours',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (livre_id) REFERENCES livres(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO auteurs (nom, prenom, nationalite) VALUES
('Hugo', 'Victor', 'Française'),
('Camus', 'Albert', 'Française'),
('Dumas', 'Alexandre', 'Française'),
('Coelho', 'Paulo', 'Brésilienne'),
('Khadra', 'Yasmina', 'Algérienne');

INSERT INTO categories (libelle) VALUES
('Roman'),
('Poésie'),
('Théâtre'),
('Essai'),
('Biographie');

INSERT INTO livres (titre, isbn, annee, quantite, auteur_id, categorie_id) VALUES
('Les Misérables', '978-2-070-36824-8', 1862, 5, 1, 1),
('L''Étranger', '978-2-070-36825-5', 1942, 3, 2, 1),
('Le Comte de Monte-Cristo', '978-2-070-36826-2', 1844, 4, 3, 1),
('L''Alchimiste', '978-2-070-36827-9', 1988, 2, 4, 1),
('L''Attentat', '978-2-070-36828-6', 2005, 3, 5, 1);


SELECT 'Base de données créée avec succès !' AS Message;
SELECT COUNT(*) AS Nombre_Auteurs FROM auteurs;
SELECT COUNT(*) AS Nombre_Categories FROM categories;
SELECT COUNT(*) AS Nombre_Livres FROM livres;