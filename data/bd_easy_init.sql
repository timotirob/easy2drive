CREATE DATABASE IF NOT EXISTS BD_EASY;
USE BD_EASY;

-- Tables de base (simplifiées pour le TP selon le schéma du sujet)
CREATE TABLE AutoEcole (
                           id INT AUTO_INCREMENT PRIMARY KEY,
                           raisonSociale VARCHAR(100),
                           rue VARCHAR(100),
                           codePostal VARCHAR(10),
                           ville VARCHAR(100)
);

CREATE TABLE Utilisateur (
                             id INT AUTO_INCREMENT PRIMARY KEY,
                             login VARCHAR(50),
                             passwordHash VARCHAR(255),
                             nom VARCHAR(50),
                             prenom VARCHAR(50),
                             email VARCHAR(100),
                             dtype VARCHAR(20), -- Pour simuler l'héritage
                             idAutoEcole INT,
                             FOREIGN KEY (idAutoEcole) REFERENCES AutoEcole(id)
);

CREATE TABLE Eleve (
                       idUtilisateur INT PRIMARY KEY,
                       dateNaissance DATE,
                       rue VARCHAR(100),
                       codePostal VARCHAR(10),
                       ville VARCHAR(100),
                       dateInscription DATE,
                       NEPH VARCHAR(20),
                       dateETG DATE,
                       echecETG BOOLEAN DEFAULT FALSE,
                       garantieReussite BOOLEAN DEFAULT FALSE,
                       FOREIGN KEY (idUtilisateur) REFERENCES Utilisateur(id) ON DELETE CASCADE
);

CREATE TABLE Moderateur (
                            idUtilisateur INT PRIMARY KEY,
                            FOREIGN KEY (idUtilisateur) REFERENCES Utilisateur(id) ON DELETE CASCADE
);

CREATE TABLE Avis (
                      id INT AUTO_INCREMENT PRIMARY KEY,
                      contenu TEXT,
                      dateDepot DATETIME,
                      publie BOOLEAN DEFAULT FALSE,
                      modere BOOLEAN DEFAULT FALSE,
                      idEleve INT,
                      idModerateur INT,
                      FOREIGN KEY (idEleve) REFERENCES Eleve(idUtilisateur),
                      FOREIGN KEY (idModerateur) REFERENCES Moderateur(idUtilisateur)
);

CREATE TABLE SerieTest (
                           id INT AUTO_INCREMENT PRIMARY KEY,
                           theme VARCHAR(50)
);

CREATE TABLE ExamenBlanc (
                             id INT AUTO_INCREMENT PRIMARY KEY,
                             nom VARCHAR(50)
);

CREATE TABLE Evaluer (
                         idEleve INT,
                         idSerieTest INT,
                         dateHeure DATETIME,
                         evaluerScore INT,
                         PRIMARY KEY(idEleve, idSerieTest, dateHeure),
                         FOREIGN KEY (idEleve) REFERENCES Eleve(idUtilisateur),
                         FOREIGN KEY (idSerieTest) REFERENCES SerieTest(id)
);

CREATE TABLE Passer (
                        idEleve INT,
                        idExamenBlanc INT,
                        dateHeure DATETIME,
                        examenScore INT,
                        PRIMARY KEY(idEleve, idExamenBlanc, dateHeure),
                        FOREIGN KEY (idEleve) REFERENCES Eleve(idUtilisateur),
                        FOREIGN KEY (idExamenBlanc) REFERENCES ExamenBlanc(id)
);

-- Données de test
INSERT INTO AutoEcole (raisonSociale, ville) VALUES ('AutoSuper', 'Paris');

-- Insertion d'un élève (Mathieu Lefranc - ID 1)
INSERT INTO Utilisateur (login, passwordHash, nom, prenom, email, dtype, idAutoEcole)
VALUES ('mathieu.lefranc', 'hash123', 'Lefranc', 'Mathieu', 'mathieu@test.fr', 'Eleve', 1);
INSERT INTO Eleve (idUtilisateur, dateNaissance, NEPH, dateETG, echecETG)
VALUES (LAST_INSERT_ID(), '2000-01-01', '123456789012', '2022-01-01', TRUE);

-- Insertion d'un modérateur (ID 2)
INSERT INTO Utilisateur (login, passwordHash, nom, prenom, email, dtype, idAutoEcole)
VALUES ('modo1', 'hashmodo', 'Dupont', 'Jean', 'modo@easy2drive.fr', 'Moderateur', 1);
INSERT INTO Moderateur (idUtilisateur) VALUES (LAST_INSERT_ID());