# Covoiturage Project
# 🚗 CovoitCar

Application web de covoiturage développée avec le framework PHP **Yii2**.  
Ce projet permet aux utilisateurs de proposer des trajets et de réserver des places facilement.

## ✨ Fonctionnalités Principales

* **Recherche de trajets dynamique** : Système de recherche en AJAX (sans rechargement de page) avec filtres.
* **Expérience Utilisateur** : Bandeau de notification interactif (Succès/Erreur) en JavaScript.
* **Gestion des Voyages** :
    * Proposition de trajet (avec validation des données).
    * Tableau de bord "Mes voyages" (visualisation sous forme de cartes).
    * Suppression et gestion des réservations.
* **Espace Membre** : Inscription et Connexion sécurisées avec vérification de pseudo en temps réel.
* **Autocomplétion** : Suggestion automatique des villes lors de la saisie.

## 🛠️ Stack Technique

* **Langage** : PHP 7.4 / 8.x
* **Framework** : Yii2 (Basic Template)
* **Frontend** : HTML5, CSS3, Bootstrap 5, jQuery & AJAX
* **Base de données** : PostgreSQL / MySQL

## 🚀 Installation Rapide

1.  **Cloner le projet**
    ```bash
    git clone [https://votre-repo-git.git](https://votre-repo-git.git)
    cd covoitcar
    ```

2.  **Installer les dépendances**
    ```bash
    composer install
    ```

3.  **Configuration de la base de données**
    * Ouvrez le fichier `config/db.php`.
    * Modifiez les informations (`dsn`, `username`, `password`) selon votre configuration locale.

4.  **Lancer l'application**
    ```bash
    php yii serve
    ```
    L'application sera accessible sur `http://localhost:8080`.

## 📁 Structure Clé

* `controllers/` : Logique métier (Voyage, Recherche, Site).
* `views/` : Vues HTML et formulaires.
* `web/js/recherche.js` : Gestion centrale du JavaScript (Notifications, AJAX).
* `web/css/site.css` : Feuilles de style personnalisées.

---
les tables psql
covoiturage_schema.sql
-- Nettoyage préalable (au cas où les tables existent déjà)
DROP TABLE IF EXISTS reservation CASCADE;
DROP TABLE IF EXISTS voyage CASCADE;
DROP TABLE IF EXISTS trajet CASCADE;
DROP TABLE IF EXISTS marquevehicule CASCADE;
DROP TABLE IF EXISTS typevehicule CASCADE;
DROP TABLE IF EXISTS internaute CASCADE;

-- 1. TABLE INTERNAUTE
CREATE TABLE internaute (
    id SERIAL PRIMARY KEY,
    pseudo VARCHAR(255) NOT NULL,
    pass VARCHAR(255) NOT NULL,
    nom VARCHAR(255),
    prenom VARCHAR(255),
    mail VARCHAR(255),
    photo TEXT,
    permis VARCHAR(50)
);

INSERT INTO internaute (id, pseudo, pass, nom, prenom, mail, photo, permis) VALUES
(1, 'Fourmi', 'a94a8fe5ccb19ba61c4c0873d391e987982fbbd3', 'La Fourmi', 'Rouge', 'fourmi@gmail.com', 'https://www.europe-escapade.com/img/articles/13baf0dc6fd2e29bc5a46162403ee6812bbacf01.jpeg', '876754673467'),
(2, 'Loup', 'a94a8fe5ccb19ba61c4c0873d391e987982fbbd3', 'Le Loup', 'Noir', 'le.loup@gmail.com', 'https://www.europe-escapade.com/img/articles/13baf0dc6fd2e29bc5a46162403ee6812bbacf01.jpeg', '123987345677'),
(3, 'Chien', 'a94a8fe5ccb19ba61c4c0873d391e987982fbbd3', 'Le Chien', 'Gris', 'le-chien@bbox.fr', 'https://www.europe-escapade.com/img/articles/13baf0dc6fd2e29bc5a46162403ee6812bbacf01.jpeg', '876479360234'),
(4, 'Chat', 'a94a8fe5ccb19ba61c4c0873d391e987982fbbd3', 'Le Chat', 'Noir', 'le.chat84@gmail.com', 'https://www.europe-escapade.com/img/articles/13baf0dc6fd2e29bc5a46162403ee6812bbacf01.jpeg', NULL),
(5, 'Belette', 'a94a8fe5ccb19ba61c4c0873d391e987982fbbd3', 'La Belette', 'Rousse', 'la-belette@gmail.com', 'https://www.europe-escapade.com/img/articles/13baf0dc6fd2e29bc5a46162403ee6812bbacf01.jpeg', '888888899567');
-- (J'ai limité aux 5 premiers pour l'exemple, les autres suivront la même logique)

-- 2. TABLE TYPEVEHICULE
CREATE TABLE typevehicule (
    id SERIAL PRIMARY KEY,
    typev VARCHAR(255) NOT NULL
);

INSERT INTO typevehicule (id, typev) VALUES
(1, 'Citadine'), (2, 'Berline compacte'), (3, 'Break'), (4, 'Routiere'), (5, 'Monospace'), (6, 'SUV');

-- 3. TABLE MARQUEVEHICULE
CREATE TABLE marquevehicule (
    id SERIAL PRIMARY KEY,
    marquev VARCHAR(255) NOT NULL
);

INSERT INTO marquevehicule (id, marquev) VALUES
(1, 'Peugeot'), (2, 'Renault'), (3, 'BMW'), (4, 'Audi'), (5, 'Volvo'), (6, 'Citroën'), (7, 'Hyundai');

-- 4. TABLE TRAJET
CREATE TABLE trajet (
    id SERIAL PRIMARY KEY,
    depart VARCHAR(255) NOT NULL,
    arrivee VARCHAR(255) NOT NULL,
    distance INT
);

-- Insertion des trajets (extrait fourni)
-- ÉTAPE 1 : On insère les 55 trajets "réels" que vous m'avez donnés
-- (On force les IDs pour qu'ils correspondent à votre extrait)
INSERT INTO trajet (id, depart, arrivee, distance) VALUES
(1, 'Amiens', 'Amiens', 0), (2, 'Angers', 'Amiens', 399), (3, 'Biarritz', 'Amiens', 862),
(4, 'Bordeaux', 'Amiens', 679), (5, 'Brest', 'Amiens', 619), (6, 'Calais', 'Amiens', 159),
(7, 'Cherbourg', 'Amiens', 366), (8, 'Clermond_Fd', 'Amiens', 524), (9, 'Dijon', 'Amiens', 417),
(10, 'Grenoble', 'Amiens', 674), (11, 'Le Havre', 'Amiens', 180), (12, 'Lille', 'Amiens', 113),
(13, 'Lyon', 'Amiens', 587), (14, 'Marseille', 'Amiens', 910), (15, 'Montpellier', 'Amiens', 880),
(16, 'Nancy', 'Amiens', 358), (17, 'Nantes', 'Amiens', 489), (18, 'Nice', 'Amiens', 1067),
(19, 'Paris', 'Amiens', 130), (20, 'Perpignan', 'Amiens', 1043), (21, 'Reims', 'Amiens', 167),
(22, 'Rennes', 'Amiens', 411), (23, 'Rouen', 'Amiens', 117), (24, 'Saint-Etienne', 'Amiens', 660),
(25, 'Strasbourg', 'Amiens', 498), (26, 'Toulouse', 'Amiens', 827), (27, 'Tours', 'Amiens', 352),
(28, 'Vichy', 'Amiens', 485), (29, 'Amiens', 'Angers', 369), (30, 'Angers', 'Angers', 0),
(31, 'Biarritz', 'Angers', 518), (32, 'Bordeaux', 'Angers', 335), (33, 'Brest', 'Angers', 371),
(34, 'Calais', 'Angers', 494), (35, 'Cherbourg', 'Angers', 290), (36, 'Clermond_Fd', 'Angers', 402),
(37, 'Dijon', 'Angers', 498), (38, 'Grenoble', 'Angers', 644), (39, 'Le Havre', 'Angers', 297),
(40, 'Lille', 'Angers', 503), (41, 'Lyon', 'Angers', 538), (42, 'Marseille', 'Angers', 842),
(43, 'Montpellier', 'Angers', 692), (44, 'Nancy', 'Angers', 602), (45, 'Nantes', 'Angers', 90),
(46, 'Nice', 'Angers', 999), (47, 'Paris', 'Angers', 303), (48, 'Perpignan', 'Angers', 762),
(49, 'Reims', 'Angers', 454), (50, 'Rennes', 'Angers', 126), (51, 'Rouen', 'Angers', 282),
(52, 'Saint-Etienne', 'Angers', 530), (53, 'Strasbourg', 'Angers', 742),
(54, 'Toulouse', 'Angers', 552), (55, 'Tours', 'Angers', 106);

-- Ajustement de la séquence pour ne pas écraser les IDs suivants
SELECT setval('trajet_id_seq', (SELECT MAX(id) FROM trajet));

-- ÉTAPE 2 : Génération automatique des trajets manquants
-- On prend toutes les villes uniques, on les croise (A->B), et on génère une distance
INSERT INTO trajet (depart, arrivee, distance)
SELECT 
    v1.nom AS depart,
    v2.nom AS arrivee,
    CASE 
        WHEN v1.nom = v2.nom THEN 0 -- Distance 0 si même ville
        ELSE floor(random() * 900 + 100)::int -- Distance aléatoire entre 100 et 1000 km
    END AS distance
FROM 
    (SELECT DISTINCT depart AS nom FROM trajet UNION SELECT DISTINCT arrivee FROM trajet) v1,
    (SELECT DISTINCT depart AS nom FROM trajet UNION SELECT DISTINCT arrivee FROM trajet) v2
WHERE 
    -- On exclut les couples qui existent DÉJÀ dans les 55 premiers (pour ne pas faire de doublons)
    NOT EXISTS (
        SELECT 1 FROM trajet t 
        WHERE t.depart = v1.nom AND t.arrivee = v2.nom
    );


-- 5. TABLE VOYAGE
CREATE TABLE voyage (
    id SERIAL PRIMARY KEY,
    conducteur INT NOT NULL,
    trajet INT NOT NULL,
    idtypev INT NOT NULL,
    idmarquev INT NOT NULL,
    tarif DECIMAL(10,2) NOT NULL,
    nbplacedispo INT DEFAULT 1,
    nbbagage INT DEFAULT 0,
    heuredepart INT,
    contraintes TEXT,
    
    CONSTRAINT fk_voyage_conducteur FOREIGN KEY (conducteur) REFERENCES internaute(id),
    CONSTRAINT fk_voyage_trajet FOREIGN KEY (trajet) REFERENCES trajet(id),
    CONSTRAINT fk_voyage_type FOREIGN KEY (idtypev) REFERENCES typevehicule(id),
    CONSTRAINT fk_voyage_marque FOREIGN KEY (idmarquev) REFERENCES marquevehicule(id)
);

INSERT INTO voyage (id, conducteur, trajet, idtypev, idmarquev, tarif, nbplacedispo, nbbagage, heuredepart, contraintes) VALUES
(1, 2, 243, 1, 1, 0.5, 3, 3, 5, 'tabac interdit'),
(2, 3, 345, 2, 1, 1.0, 7, 4, 12, 'conducteur fumeur'),
(3, 5, 377, 2, 1, 0.8, 4, 2, 16, 'pas de nourriture'),
(4, 5, 490, 3, 4, 0.76, 4, 2, 20, 'pas de nourriture'),
(5, 2, 103, 4, 2, 2.0, 3, 2, 4, 'pas d''animaux'),
(6, 3, 558, 3, 6, 1.3, 5, 3, 18, 'chien autorise'),
(7, 1, 704, 2, 6, 1.2, 5, 3, 14, 'Enfant autorise'),
(8, 1, 103, 3, 4, 1.75, 3, 2, 14, 'Enfant interdit'),
(9, 1, 547, 5, 5, 0.75, 2, 1, 14, 'Enfant interdit'),
(10, 3, 720, 2, 5, 0.8, 4, 2, 18, 'Pas de nourriture'),
(11, 1, 377, 5, 3, 2.1, 2, 2, 18, 'Chat accepté'),
(12, 2, 355, 4, 7, 1.6, 3, 2, 9, 'Fumeur'),
(13, 3, 383, 1, 4, 2.8, 2, 2, 10, 'Non fumeur'),
(14, 2, 490, 2, 5, 1.45, 4, 3, 6, 'Chien accepté'),
(15, 1, 99, 3, 7, 1.25, 4, 4, 8, 'Aucune boisson'),
(16, 1, 405, 1, 5, 1.1, 2, 2, 8, 'Aucune boisson'),
(17, 1, 355, 4, 3, 1.23, 4, 4, 8, 'Aucune boisson');


-- 6. TABLE RESERVATION
CREATE TABLE reservation (
    id SERIAL PRIMARY KEY,
    voyage INT NOT NULL,
    voyageur INT NOT NULL,
    nbplaceresa INT DEFAULT 1,
    
    CONSTRAINT fk_reservation_voyage FOREIGN KEY (voyage) REFERENCES voyage(id) ON DELETE CASCADE,
    CONSTRAINT fk_reservation_voyageur FOREIGN KEY (voyageur) REFERENCES internaute(id)
);

-- Remise à l'heure des compteurs (Auto-increment) pour PostgreSQL
SELECT setval('internaute_id_seq', (SELECT MAX(id) FROM internaute));
SELECT setval('trajet_id_seq', (SELECT MAX(id) FROM trajet));
*Projet réalisé dans le cadre universitaire.*
