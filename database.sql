-- ============================================
--  SONATRACH - Gestion des Formations
--  Base de données MySQL
-- ============================================

CREATE DATABASE IF NOT EXISTS sonatrach_formations
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sonatrach_formations;

-- ============================================
--  TABLE : utilisateurs
-- ============================================
CREATE TABLE utilisateurs (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  matricule  VARCHAR(30)  UNIQUE NOT NULL,
  nom        VARCHAR(80)  NOT NULL,
  prenom     VARCHAR(80)  NOT NULL,
  email      VARCHAR(120) UNIQUE NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,
  role       ENUM('admin','formateur','participant') DEFAULT 'participant',
  actif      TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
--  TABLE : formations
-- ============================================
CREATE TABLE formations (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  code        VARCHAR(20) UNIQUE NOT NULL,
  titre       VARCHAR(200) NOT NULL,
  description TEXT,
  domaine     ENUM('HSE','Technique','Management','Informatique','Langue','Autre') NOT NULL,
  formateur_id INT,
  lieu        VARCHAR(150),
  date_debut  DATE NOT NULL,
  date_fin    DATE NOT NULL,
  duree_heures INT DEFAULT 0,
  places_max  INT DEFAULT 20,
  statut      ENUM('Planifiée','En cours','Terminée','Annulée') DEFAULT 'Planifiée',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (formateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
);

-- ============================================
--  TABLE : participants (employés)
-- ============================================
CREATE TABLE participants (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  utilisateur_id INT UNIQUE,
  matricule   VARCHAR(30) UNIQUE NOT NULL,
  nom         VARCHAR(80) NOT NULL,
  prenom      VARCHAR(80) NOT NULL,
  genre       ENUM('M.','Mme','Mlle') DEFAULT 'M.',
  email       VARCHAR(120),
  telephone   VARCHAR(20),
  poste       VARCHAR(100),
  direction   VARCHAR(100),
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
);

-- ============================================
--  TABLE : affectations
-- ============================================
CREATE TABLE affectations (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  formation_id    INT NOT NULL,
  participant_id  INT NOT NULL,
  date_affectation DATE DEFAULT (CURRENT_DATE),
  statut          ENUM('En attente','Confirmée','Annulée') DEFAULT 'En attente',
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_affectation (formation_id, participant_id),
  FOREIGN KEY (formation_id)   REFERENCES formations(id)   ON DELETE CASCADE,
  FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
);

-- ============================================
--  TABLE : presences
-- ============================================
CREATE TABLE presences (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  formation_id    INT NOT NULL,
  participant_id  INT NOT NULL,
  date_seance     DATE NOT NULL,
  statut          ENUM('Présent','Absent','Retard') DEFAULT 'Présent',
  FOREIGN KEY (formation_id)   REFERENCES formations(id)   ON DELETE CASCADE,
  FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
);

-- ============================================
--  TABLE : evaluations
-- ============================================
CREATE TABLE evaluations (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  formation_id    INT NOT NULL,
  participant_id  INT NOT NULL,
  note            DECIMAL(4,2),
  appreciation    ENUM('Insuffisant','Passable','Bien','Très bien','Excellent'),
  commentaire     TEXT,
  date_eval       DATE DEFAULT (CURRENT_DATE),
  FOREIGN KEY (formation_id)   REFERENCES formations(id)   ON DELETE CASCADE,
  FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
);

-- ============================================
--  TABLE : attestations
-- ============================================
CREATE TABLE attestations (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  numero          VARCHAR(40) UNIQUE NOT NULL,
  formation_id    INT NOT NULL,
  participant_id  INT NOT NULL,
  date_emission   DATE DEFAULT (CURRENT_DATE),
  note_finale     DECIMAL(4,2),
  FOREIGN KEY (formation_id)   REFERENCES formations(id)   ON DELETE CASCADE,
  FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
);

-- ============================================
--  DONNÉES DE TEST
-- ============================================

-- Utilisateurs (mot de passe = "password" hashé)
INSERT INTO utilisateurs (matricule, nom, prenom, email, mot_de_passe, role) VALUES
('ADMIN-001',    'Admin',    'RH',      'admin@sonatrach.dz',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('FORM-001',     'MEBARKI',  'Rachid',  'r.mebarki@sonatrach.dz',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'formateur'),
('SON-2024-001', 'BENALI',   'Ahmed',   'a.benali@sonatrach.dz',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'participant'),
('SON-2024-002', 'KHELIFI',  'Yasmine', 'y.khelifi@sonatrach.dz',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'participant'),
('SON-2024-003', 'MEZIANE',  'Karim',   'k.meziane@sonatrach.dz',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'participant'),
('SON-2024-004', 'HAMIDI',   'Nadia',   'n.hamidi@sonatrach.dz',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'participant'),
('SON-2024-005', 'OUALI',    'Salim',   's.ouali@sonatrach.dz',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'participant');

-- Participants
INSERT INTO participants (utilisateur_id, matricule, nom, prenom, genre, email, telephone, poste, direction) VALUES
(3, 'SON-2024-001', 'BENALI',  'Ahmed',   'M.',  'a.benali@sonatrach.dz',  '0555 12 34 56', 'Ingénieur Petroleum',   'Direction Exploration'),
(4, 'SON-2024-002', 'KHELIFI', 'Yasmine', 'Mme', 'y.khelifi@sonatrach.dz', '0555 23 45 67', 'Technicienne HSE',       'Direction HSE'),
(5, 'SON-2024-003', 'MEZIANE', 'Karim',   'M.',  'k.meziane@sonatrach.dz', '0555 34 56 78', 'Chef de Projet',         'Direction Production'),
(6, 'SON-2024-004', 'HAMIDI',  'Nadia',   'Mme', 'n.hamidi@sonatrach.dz',  '0555 45 67 89', 'Analyste Données',       'DSI'),
(7, 'SON-2024-005', 'OUALI',   'Salim',   'M.',  's.ouali@sonatrach.dz',   '0555 56 78 90', 'Ingénieur Forage',       'Direction Forage');

-- Formations
INSERT INTO formations (code, titre, description, domaine, formateur_id, lieu, date_debut, date_fin, duree_heures, places_max, statut) VALUES
('F001', 'Sécurité Industrielle HSE Niveau 2', 'Formation avancée en sécurité industrielle et gestion des risques.', 'HSE', 2, 'Salle A3 - Siège', '2025-01-15', '2025-02-20', 40, 20, 'En cours'),
('F002', 'Python pour Ingénierie Pétrolière',  'Introduction à Python avec applications en ingénierie pétrolière.', 'Informatique', 2, 'Salle Informatique B1', '2025-01-20', '2025-03-10', 60, 15, 'En cours'),
('F003', 'Management de Projet PMI',           'Certification en gestion de projet selon les standards PMI/PMP.', 'Management', 2, 'Centre HMD', '2025-02-01', '2025-04-30', 80, 25, 'En cours'),
('F004', 'Langue Anglais Technique B2',        'Anglais technique niveau B2 pour ingénieurs et cadres.', 'Langue', 2, 'Salle de Langue L1', '2024-10-01', '2024-12-31', 120, 20, 'Terminée'),
('F005', 'Forage Directionnel Avancé',         'Techniques avancées de forage directionnel et horizontal.', 'Technique', 2, 'Centre Technique Skikda', '2025-03-15', '2025-05-15', 50, 12, 'Planifiée');

-- Affectations
INSERT INTO affectations (formation_id, participant_id, statut) VALUES
(1, 1, 'Confirmée'), (1, 2, 'Confirmée'),
(2, 1, 'Confirmée'), (2, 4, 'Confirmée'),
(3, 3, 'Confirmée'), (3, 2, 'En attente'),
(4, 3, 'Confirmée'), (5, 5, 'En attente');
