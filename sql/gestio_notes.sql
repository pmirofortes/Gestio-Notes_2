-- base de dades del projecte gestio-notes
-- (notes dels alumnes d'un institut)

DROP DATABASE IF EXISTS gestio_notes;
CREATE DATABASE gestio_notes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestio_notes;

-- usuaris que poden fer login
CREATE TABLE rols (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE usuaris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    cognoms VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    contrasenya VARCHAR(255) NOT NULL,   -- aqui va el hash, no la contrasenya
    rol_id INT NOT NULL,
    FOREIGN KEY (rol_id) REFERENCES rols(id)
) ENGINE=InnoDB;

-- estructura de l'institut: etapa -> curs -> classe
-- aixi si s'afegeixen mes cursos o classes no cal canviar res
CREATE TABLE etapes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    etapa_id INT NOT NULL,
    FOREIGN KEY (etapa_id) REFERENCES etapes(id)
) ENGINE=InnoDB;

CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    curs_id INT NOT NULL,
    any_academic VARCHAR(9) NOT NULL,
    FOREIGN KEY (curs_id) REFERENCES cursos(id)
) ENGINE=InnoDB;

-- cada assignatura es d'un curs
CREATE TABLE assignatures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    curs_id INT NOT NULL,
    FOREIGN KEY (curs_id) REFERENCES cursos(id)
) ENGINE=InnoDB;

-- alumnes i notes
CREATE TABLE alumnes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    cognoms VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    data_naixement DATE NOT NULL,
    classe_id INT NOT NULL,
    FOREIGN KEY (classe_id) REFERENCES classes(id)
) ENGINE=InnoDB;

-- un alumne nomes pot tenir una nota per assignatura (per aixo el unique)
CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alumne_id INT NOT NULL,
    assignatura_id INT NOT NULL,
    nota DECIMAL(4,2) NOT NULL,
    FOREIGN KEY (alumne_id) REFERENCES alumnes(id) ON DELETE CASCADE,
    FOREIGN KEY (assignatura_id) REFERENCES assignatures(id),
    UNIQUE KEY alumne_assignatura (alumne_id, assignatura_id),
    CHECK (nota >= 0 AND nota <= 10)
) ENGINE=InnoDB;

-- dades d'exemple

INSERT INTO rols (nom) VALUES
('admin'),
('professor');

-- contrasenyes: admin = Admin1234, professors = Profe1234 i Profe5678
INSERT INTO usuaris (nom, cognoms, email, contrasenya, rol_id) VALUES
('Anna', 'Puig Roure', 'admin@escola.cat', '$2y$10$yO.JoWPLLwbKR4NNNxzVAOJdkASak7lCgTlKdhcDaz.OYk2.CBC2q', 1),
('Marta', 'Vidal Serra', 'marta.vidal@escola.cat', '$2y$10$2BNkepiZetiimYg0XE10W.osI1x4GDhr3ZtDSqGXg3jpbOUc5O9M6', 2),
('Jordi', 'Ferrer Canals', 'jordi.ferrer@escola.cat', '$2y$10$88kunxCWII90Bx8E07DpDOVIC1Vsf4npkiRICfNzu11dZCC96n/G6', 2);

INSERT INTO etapes (nom) VALUES
('Cicle Formatiu de Grau Superior'),
('Batxillerat');

INSERT INTO cursos (nom, etapa_id) VALUES
('1r DAW', 1),
('2n DAW', 1),
('1r Batxillerat', 2);

INSERT INTO classes (nom, curs_id, any_academic) VALUES
('1r DAW A', 1, '2026-2027'),
('1r DAW B', 1, '2026-2027'),
('2n DAW A', 2, '2026-2027'),
('1r BATX A', 3, '2026-2027');

INSERT INTO assignatures (nom, curs_id) VALUES
('Programació', 1),
('Bases de dades', 1),
('Llenguatges de marques', 1),
('Sistemes informàtics', 1),
('Entorns de desenvolupament', 1),
('Formació i orientació laboral', 1),
('Desenvolupament web en entorn servidor', 2),
('Desenvolupament web en entorn client', 2),
('Disseny d''interfícies web', 2),
('Desplegament d''aplicacions web', 2),
('Empresa i iniciativa emprenedora', 2),
('Llengua catalana', 3),
('Llengua castellana', 3),
('Matemàtiques', 3),
('Anglès', 3);

INSERT INTO alumnes (nom, cognoms, email, data_naixement, classe_id) VALUES
('Pau', 'Garcia Soler', 'pau.garcia@alumnes.escola.cat', '2005-01-01', 1),
('Laia', 'Martí Roca', 'laia.marti@alumnes.escola.cat', '2006-06-08', 1),
('Arnau', 'Vila Pons', 'arnau.vila@alumnes.escola.cat', '2007-11-15', 1),
('Núria', 'Ferrer Costa', 'nuria.ferrer@alumnes.escola.cat', '2005-04-22', 1),
('Marc', 'Serra Bosch', 'marc.serra@alumnes.escola.cat', '2006-09-01', 1),
('Júlia', 'Roig Casals', 'julia.roig@alumnes.escola.cat', '2007-02-08', 1),
('Oriol', 'Pujol Mas', 'oriol.pujol@alumnes.escola.cat', '2005-07-15', 1),
('Aina', 'Camps Ribas', 'aina.camps@alumnes.escola.cat', '2006-12-22', 1),
('Biel', 'Soler Vidal', 'biel.soler@alumnes.escola.cat', '2007-05-01', 2),
('Clàudia', 'Mas Ferrer', 'claudia.mas@alumnes.escola.cat', '2005-10-08', 2),
('Eric', 'Nadal Prat', 'eric.nadal@alumnes.escola.cat', '2006-03-15', 2),
('Sara', 'Molina Rius', 'sara.molina@alumnes.escola.cat', '2007-08-22', 2),
('Joan', 'Canals Vila', 'joan.canals@alumnes.escola.cat', '2005-01-01', 2),
('Mireia', 'Bosch Serra', 'mireia.bosch@alumnes.escola.cat', '2006-06-08', 2),
('Pol', 'Ribas Casas', 'pol.ribas@alumnes.escola.cat', '2004-11-15', 3),
('Ona', 'Castells Pla', 'ona.castells@alumnes.escola.cat', '2004-04-22', 3),
('Aleix', 'Marín Gil', 'aleix.marin@alumnes.escola.cat', '2004-09-01', 3),
('Carla', 'Esteve Roca', 'carla.esteve@alumnes.escola.cat', '2004-02-08', 3),
('Roger', 'Sala Mora', 'roger.sala@alumnes.escola.cat', '2004-07-15', 3),
('Berta', 'Llopis Font', 'berta.llopis@alumnes.escola.cat', '2004-12-22', 3),
('Nil', 'Vallès Ruiz', 'nil.valles@alumnes.escola.cat', '2004-05-01', 3),
('Adrià', 'Costa Nogués', 'adria.costa@alumnes.escola.cat', '2010-10-08', 4),
('Emma', 'Fabra Llull', 'emma.fabra@alumnes.escola.cat', '2010-03-15', 4),
('Max', 'Bertran Oró', 'max.bertran@alumnes.escola.cat', '2010-08-22', 4),
('Lia', 'Planas Cid', 'lia.planas@alumnes.escola.cat', '2010-01-01', 4);

INSERT INTO notes (alumne_id, assignatura_id, nota) VALUES
(1, 1, 6.8),
(1, 2, 9.1),
(1, 3, 5.0),
(1, 4, 7.1),
(1, 6, 8.2),
(2, 3, 5.1),
(2, 4, 4.2),
(2, 6, 8.8),
(3, 1, 7.9),
(3, 2, 5.1),
(4, 1, 4.0),
(4, 2, 7.1),
(4, 3, 6.5),
(4, 5, 7.3),
(4, 6, 8.1),
(5, 1, 6.2),
(5, 2, 7.3),
(5, 3, 4.3),
(5, 4, 8.4),
(5, 5, 6.7),
(6, 1, 6.2),
(6, 3, 6.9),
(6, 4, 5.0),
(6, 5, 3.8),
(6, 6, 9.3),
(7, 1, 7.5),
(7, 2, 6.6),
(7, 3, 9.3),
(7, 4, 6.5),
(7, 5, 9.5),
(8, 1, 7.1),
(8, 2, 5.5),
(8, 4, 6.6),
(8, 6, 5.4),
(9, 1, 3.7),
(9, 2, 7.4),
(9, 3, 6.9),
(9, 4, 9.5),
(9, 5, 6.7),
(9, 6, 8.9),
(10, 2, 9.4),
(10, 4, 9.5),
(10, 5, 8.0),
(11, 1, 6.4),
(11, 5, 3.9),
(11, 6, 6.7),
(12, 1, 8.4),
(12, 2, 6.4),
(12, 3, 3.5),
(12, 4, 9.6),
(12, 5, 8.7),
(12, 6, 7.5),
(13, 3, 7.6),
(13, 4, 5.5),
(13, 5, 8.5),
(14, 1, 8.2),
(14, 2, 4.9),
(14, 3, 9.7),
(14, 5, 4.0),
(14, 6, 9.6),
(15, 9, 6.2),
(15, 11, 4.8),
(16, 7, 4.2),
(16, 9, 5.8),
(16, 10, 8.5),
(16, 11, 6.8),
(17, 7, 5.5),
(17, 8, 4.3),
(17, 10, 8.7),
(17, 11, 6.9),
(18, 7, 5.7),
(18, 8, 7.9),
(18, 9, 6.1),
(18, 10, 9.5),
(18, 11, 7.0),
(19, 8, 8.4),
(19, 9, 8.1),
(19, 11, 6.9),
(20, 8, 9.7),
(20, 9, 9.0),
(20, 10, 6.3),
(20, 11, 4.0),
(21, 7, 5.7),
(21, 8, 6.7),
(21, 10, 6.5),
(21, 11, 6.6),
(22, 12, 8.7),
(23, 12, 9.7),
(23, 14, 6.2),
(24, 13, 9.7),
(24, 14, 4.5),
(24, 15, 7.2),
(25, 12, 4.2),
(25, 13, 7.1),
(25, 14, 4.9),
(25, 15, 5.2);
