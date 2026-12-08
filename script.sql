CREATE TABLE Utilisateur(
id_utilisateur INT AUTO_INCREMENT,
nom_utilisateur VARCHAR(50) NOT NULL,
email VARCHAR(255) NOT NULL,
mot_de_passe VARCHAR(255) NOT NULL,
PRIMARY KEY(id_utilisateur),
UNIQUE(email)
);

CREATE TABLE Musique(
id_musique INT AUTO_INCREMENT,
titre VARCHAR(255) NOT NULL,
auteur VARCHAR(255) NOT NULL,
duree INT NOT NULL,
album VARCHAR(255),
PRIMARY KEY(id_musique)
);

CREATE TABLE Avoir(
id_utilisateur INT,
id_musique INT,
note TINYINT NULL,
PRIMARY KEY(id_utilisateur, id_musique),
FOREIGN KEY(id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE,
FOREIGN KEY(id_musique) REFERENCES Musique(id_musique) ON DELETE CASCADE,
CHECK (note BETWEEN 0 AND 5)
);

INSERT INTO Utilisateur (nom_utilisateur, email, mot_de_passe) VALUES
('Staf',  'staf@test.fr',  '$2y$10$On2uHMXgKVPtAPfaAtDlhuJybP8KTsrsMxVIovhtkGciec7WLr5Ji'),
('Alice', 'alice@test.fr', '$2y$10$On2uHMXgKVPtAPfaAtDlhuJybP8KTsrsMxVIovhtkGciec7WLr5Ji');

INSERT INTO Musique (titre, auteur, duree, album) VALUES
('Get Lucky', 'Daft Punk', 369, 'Random Access Memories'),
('Bohemian Rhapsody', 'Queen', 354, 'A Night at the Opera'),
('Blinding Lights', 'The Weeknd', 200, 'After Hours'),
('Alors on danse', 'Stromae', 206, 'Cheese'),
('Tout oublier', 'Angèle', 200, NULL);

INSERT INTO Avoir (id_utilisateur, id_musique, note) VALUES
(1, 1, 5), (1, 3, NULL), (2, 2, 4);