CREATE DATABASE livraison;
USE livraison;

CREATE TABLE liv_livreurs(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50),
    salaire DECIMAL
);

CREATE TABLE liv_vehicules(
    id INT PRIMARY KEY AUTO_INCREMENT,
    matricule VARCHAR(50),
    ref VARCHAR(50)
);

CREATE TABLE liv_affectations(
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_livreur INT NOT NULL,
    id_vehicule INT NOT NULL,
    daty DATE NOT NULL,  
    FOREIGN KEY (id_livreur) REFERENCES liv_livreurs(id),  
    FOREIGN KEY (id_vehicule) REFERENCES liv_vehicules(id)
);

CREATE TABLE liv_colis(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50),
    poids DECIMAL,
    prix DECIMAL
);

CREATE TABLE liv_statut(
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(50)
);

CREATE TABLE liv_livraisons(
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_colis INT,
    id_statut INT,
    adresse_depart VARCHAR(50),
    adresse_destination VARCHAR(50),
    id_affectation INT,
    cout_revient decimal,
    FOREIGN KEY (id_colis) REFERENCES liv_colis(id),
    FOREIGN KEY (id_statut) REFERENCES liv_statut(id),
    FOREIGN KEY (id_affectation) REFERENCES liv_affectations(id)
);

--VIEWS
-- Vue détaillée des affectations
CREATE VIEW v_affectations AS
SELECT 
    a.id AS id_affectation,
    a.daty AS date_affectation,
    l.id AS id_livreur,
    l.nom AS nom_livreur,
    l.salaire AS salaire_livreur,
    v.id AS id_vehicule,
    v.matricule AS matricule_vehicule,
    v.ref AS reference_vehicule
FROM liv_affectations a
INNER JOIN liv_livreurs l ON a.id_livreur = l.id
INNER JOIN liv_vehicules v ON a.id_vehicule = v.id
ORDER BY a.daty DESC;

-- Pour consulter la vue
SELECT * FROM v_affectations;




-- Vue détaillée des livraisons
CREATE VIEW v_livraisons AS
SELECT 
    liv.id AS id_livraison,
    liv.adresse_depart,
    liv.adresse_destination,
    c.id AS id_colis,
    c.nom AS nom_colis,
    c.poids AS poids_colis,
    c.prix AS prix_colis,
    s.id AS id_statut,
    s.title AS statut_livraison,
    a.id AS id_affectation,
    a.daty AS date_affectation,
    l.nom AS nom_livreur,
    l.salaire AS salaire_livreur,
    v.matricule AS matricule_vehicule,
    v.ref AS reference_vehicule
FROM liv_livraisons liv
INNER JOIN liv_colis c ON liv.id_colis = c.id
INNER JOIN liv_statut s ON liv.id_statut = s.id
LEFT JOIN liv_affectations a ON liv.id_affectation = a.id
LEFT JOIN liv_livreurs l ON a.id_livreur = l.id
LEFT JOIN liv_vehicules v ON a.id_vehicule = v.id
ORDER BY liv.id DESC;

-- Pour consulter la vue
SELECT * FROM v_livraisons;






-- INSERTS :
-- Insertions pour liv_livreurs
INSERT INTO liv_livreurs (nom, salaire) VALUES
('Rakoto Jean', 800000),
('Rabe Marie', 750000),
('Randria Paul', 820000),
('Rasoло Sophie', 780000),
('Razafy Michel', 850000);

-- Insertions pour liv_vehicules
INSERT INTO liv_vehicules (matricule, ref) VALUES
('1234 TAA', 'MOTO-001'),
('5678 TBB', 'MOTO-002'),
('9012 TCC', 'CAMION-001'),
('3456 TDD', 'MOTO-003'),
('7890 TEE', 'CAMION-002');

-- Insertions pour liv_affectations
INSERT INTO liv_affectations (id_livreur, id_vehicule, daty) VALUES
(1, 1, '2024-12-01'),
(2, 2, '2024-12-01'),
(3, 3, '2024-12-02'),
(4, 4, '2024-12-03'),
(5, 5, '2024-12-03'),
(1, 2, '2024-12-05'),
(3, 1, '2024-12-06');

-- Insertions pour liv_colis
INSERT INTO liv_colis (nom, poids, prix) VALUES
('Documents', 0.5, 5000),
('Vêtements', 2.5, 15000),
('Électronique', 1.2, 50000),
('Livres', 3.0, 20000),
('Alimentaire', 5.0, 30000),
('Jouets', 1.8, 25000),
('Cosmétiques', 0.8, 35000),
('Ustensiles', 4.0, 18000);

-- Insertions pour liv_statut
INSERT INTO liv_statut (title) VALUES
('En attente'),
('En cours de livraison'),
('Livré'),
('Retourné'),
('Annulé');

-- Insertions pour liv_livraisons
INSERT INTO liv_livraisons (id_colis, id_statut, adresse_depart, adresse_destination, id_affectation,cout_revient) VALUES
(1, 2, 'Analakely', 'Ambohijatovo', 1, 12000),
(2, 3, 'Ankorondrano', 'Ivandry', 2, 15000),
(3, 2, 'Behoririka', 'Tanjombato', 3, 2000),
(4, 1, 'Ambatobe', 'Ankazobe', NULL, 19000),
(5, 2, 'Soarano', 'Andohalo', 4, 22000),
(6, 3, 'Tsaralalana', 'Ambohimanarina', 5, 15000),
(7, 1, 'Analakely', 'Antananarivo', NULL, 11000),
(8, 2, 'Antaninarenina', 'Anosibe', 6, 1000);






-- Exemples de requêtes utiles :

-- Livraisons en cours
SELECT * FROM v_livraisons 
WHERE statut_livraison = 'En cours de livraison';

-- Livraisons sans affectation
SELECT * FROM v_livraisons 
WHERE id_affectation IS NULL;

-- Livraisons par livreur
SELECT nom_livreur, COUNT(*) AS nb_livraisons
FROM v_livraisons
WHERE nom_livreur IS NOT NULL
GROUP BY nom_livreur;

-- Revenus par statut
SELECT statut_livraison, SUM(prix_colis) AS total_prix
FROM v_livraisons
GROUP BY statut_livraison;




