#  Application de Gestion de Stock
##  Description
Cette application est un système complet de gestion de stock développé en PHP (PDO, MySQL).
Elle permet de gérer efficacement les produits, les mouvements (entrées/sorties), et d’assurer un suivi clair des opérations réalisées par les utilisateurs.
Elle est destinée aux petites et moyennes entreprises souhaitant suivre leurs produits en temps réel, générer des rapports et améliorer la traçabilité des opérations.
##  Fonctionnalités principales
###  Gestion des utilisateurs
- Authentification et rôles (administrateur / employé).
- Chaque mouvement est lié à l’utilisateur qui l’a réalisé.
###  Gestion des produits
- Ajout, modification et suppression de produits.
- Gestion du stock en temps réel (quantité disponible).
- Vérification automatique pour éviter les stocks négatifs.
###  Gestion des mouvements (opérations)
- Entrée : ajout de stock.
- Sortie : retrait de stock (équivaut à une vente).
- Association de chaque mouvement à un produit et à un utilisateur.
- Contrôle du stock avant toute sortie (impossible de dépasser le stock disponible).
###  Tableau de bord administrateur
- Vue globale des produits et des mouvements.
- Visualisation des gains générés par les ventes (sorties).
- Suivi des opérations par utilisateur
###  Tableau de bord employé
- Consultation et gestion des produits.
- Suivi de ses propres opérations.
###  Recherche et filtrage
- Recherche des mouvements par produit.
- Filtrage par intervalle de dates.
- Filtrage par utilisateur (qui a fait le mouvement).
###  Exportation en PDF
- Génération d’un rapport des mouvements en PDF.
- En-tête dynamique avec les dates réelles des opérations exportées.
- Tableau clair et lisible.
###  Technologies utilisées
- Backend : PHP (PDO)
- Base de données : MySQL
- Frontend : HTML, CSS, Bootstrap
- Rapports : FPDF (pour génération de PDF)
###  Installation
1. Cloner le projet
   ```
   git clone https://github.com/EbroVital/GestionStock.git
   cd GestionStock
    ```
2. Configurer la base de données
- Importer le fichier database.sql dans MySQL.
  ```
    -- -----------------------------------------------------
  -- Base de données : gestion_stock
  -- -----------------------------------------------------
  
  CREATE DATABASE IF NOT EXISTS gestion_stock;
  USE gestion_stock;

  -- -----------------------------------------------------
  -- Table des utilisateurs
  -- -----------------------------------------------------
  CREATE TABLE utilisateurs (
      id INT AUTO_INCREMENT PRIMARY KEY,
      nom VARCHAR(100) NOT NULL,
      email VARCHAR(150) UNIQUE NOT NULL,
      mot_de_passe VARCHAR(255) NOT NULL,
      role ENUM('admin', 'employe') DEFAULT 'employe',
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  );

  -- -----------------------------------------------------
  -- Table des produits
  -- -----------------------------------------------------
  CREATE TABLE produits (
      id INT AUTO_INCREMENT PRIMARY KEY,
      nom VARCHAR(150) NOT NULL,
      prix DECIMAL(10,2) NOT NULL DEFAULT 0,
      quantite INT NOT NULL DEFAULT 0,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  );

  -- -----------------------------------------------------
  -- Table des mouvements
  -- -----------------------------------------------------
  CREATE TABLE mouvements (
      id INT AUTO_INCREMENT PRIMARY KEY,
      produit_id INT NOT NULL,
      user_id INT NOT NULL,
      type ENUM('ENTREE', 'SORTIE') NOT NULL,
      quantite INT NOT NULL,
      date_mouvement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE,
      FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
  );

  -- -----------------------------------------------------
  -- Données initiales
  -- -----------------------------------------------------
  
  -- Utilisateurs (mot de passe = 'admin123' et 'employe123', à re-hasher dans ton appli)
  INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES
  ('Admin', 'admin@example.com', 'admin123', 'admin'),
  ('Employé', 'employe@example.com', 'employe123', 'employe');

  -- Produits
  INSERT INTO produits (nom, prix, quantite) VALUES
  ('Ordinateur portable', 250000, 10),
  ('Clavier mécanique', 25000, 20),
  ('Souris sans fil', 15000, 30),
  ('Écran 24 pouces', 75000, 15);

  -- Mouvements
  INSERT INTO mouvements (produit_id, user_id, type, quantite) VALUES
  (1, 1, 'ENTREE', 5),
  (2, 2, 'SORTIE', 2),
  (3, 1, 'ENTREE', 10),
  (4, 2, 'SORTIE', 1);
  ```
- Modifier les identifiants de connexion dans config/db.php.
3. Lancer l’application
- Placer le projet dans www (Wamp) ou htdocs (Xampp).
- Accéder via http://localhost/GestionStock



