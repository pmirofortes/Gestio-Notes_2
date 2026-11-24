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

CREATE TABLE assignatures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- quines assignatures es fan a cada classe (n a n)
-- la classe ja te curs i any academic, per tant l'assignatura no els ha de repetir
CREATE TABLE classe_assignatura (
    id INT AUTO_INCREMENT PRIMARY KEY,
    classe_id INT NOT NULL,
    assignatura_id INT NOT NULL,
    FOREIGN KEY (classe_id) REFERENCES classes(id),
    FOREIGN KEY (assignatura_id) REFERENCES assignatures(id),
    UNIQUE KEY classe_assignatura_unica (classe_id, assignatura_id)
) ENGINE=InnoDB;

-- l'alumne no te classe: es matricula d'assignatures
CREATE TABLE alumnes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    cognoms VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    data_naixement DATE NOT NULL
) ENGINE=InnoDB;

-- taula intermedia entre l'alumne i l'assignatura d'una classe (n a n), amb la nota
-- aixi un alumne pot repetir una assignatura de primer mentre en fa de segon
-- nota NULL vol dir que esta matriculat pero encara no te nota
CREATE TABLE matricules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alumne_id INT NOT NULL,
    classe_assignatura_id INT NOT NULL,
    nota DECIMAL(4,2) NULL,
    FOREIGN KEY (alumne_id) REFERENCES alumnes(id),
    FOREIGN KEY (classe_assignatura_id) REFERENCES classe_assignatura(id),
    UNIQUE KEY alumne_classe_assignatura (alumne_id, classe_assignatura_id)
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

INSERT INTO assignatures (nom) VALUES
('Programació'),
('Bases de dades'),
('Llenguatges de marques'),
('Sistemes informàtics'),
('Entorns de desenvolupament'),
('Formació i orientació laboral'),
('Desenvolupament web en entorn servidor'),
('Desenvolupament web en entorn client'),
('Disseny d''interfícies web'),
('Desplegament d''aplicacions web'),
('Empresa i iniciativa emprenedora'),
('Llengua catalana'),
('Llengua castellana'),
('Matemàtiques'),
('Anglès');

INSERT INTO classe_assignatura (classe_id, assignatura_id) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(2, 5),
(2, 6),
(3, 7),
(3, 8),
(3, 9),
(3, 10),
(3, 11),
(4, 12),
(4, 13),
(4, 14),
(4, 15);

INSERT INTO alumnes (nom, cognoms, email, data_naixement) VALUES
('Pau', 'Garcia Soler', 'pau.garcia@alumnes.escola.cat', '2005-01-01'),
('Laia', 'Martí Roca', 'laia.marti@alumnes.escola.cat', '2006-06-08'),
('Arnau', 'Vila Pons', 'arnau.vila@alumnes.escola.cat', '2007-11-15'),
('Núria', 'Ferrer Costa', 'nuria.ferrer@alumnes.escola.cat', '2005-04-22'),
('Marc', 'Serra Bosch', 'marc.serra@alumnes.escola.cat', '2006-09-01'),
('Júlia', 'Roig Casals', 'julia.roig@alumnes.escola.cat', '2007-02-08'),
('Oriol', 'Pujol Mas', 'oriol.pujol@alumnes.escola.cat', '2005-07-15'),
('Aina', 'Camps Ribas', 'aina.camps@alumnes.escola.cat', '2006-12-22'),
('Biel', 'Soler Vidal', 'biel.soler@alumnes.escola.cat', '2007-05-01'),
('Clàudia', 'Mas Ferrer', 'claudia.mas@alumnes.escola.cat', '2005-10-08'),
('Eric', 'Nadal Prat', 'eric.nadal@alumnes.escola.cat', '2006-03-15'),
('Sara', 'Molina Rius', 'sara.molina@alumnes.escola.cat', '2007-08-22'),
('Joan', 'Canals Vila', 'joan.canals@alumnes.escola.cat', '2005-01-01'),
('Mireia', 'Bosch Serra', 'mireia.bosch@alumnes.escola.cat', '2006-06-08'),
('Pol', 'Ribas Casas', 'pol.ribas@alumnes.escola.cat', '2004-11-15'),
('Ona', 'Castells Pla', 'ona.castells@alumnes.escola.cat', '2004-04-22'),
('Aleix', 'Marín Gil', 'aleix.marin@alumnes.escola.cat', '2004-09-01'),
('Carla', 'Esteve Roca', 'carla.esteve@alumnes.escola.cat', '2004-02-08'),
('Roger', 'Sala Mora', 'roger.sala@alumnes.escola.cat', '2004-07-15'),
('Berta', 'Llopis Font', 'berta.llopis@alumnes.escola.cat', '2004-12-22'),
('Nil', 'Vallès Ruiz', 'nil.valles@alumnes.escola.cat', '2004-05-01'),
('Adrià', 'Costa Nogués', 'adria.costa@alumnes.escola.cat', '2010-10-08'),
('Emma', 'Fabra Llull', 'emma.fabra@alumnes.escola.cat', '2010-03-15'),
('Max', 'Bertran Oró', 'max.bertran@alumnes.escola.cat', '2010-08-22'),
('Lia', 'Planas Cid', 'lia.planas@alumnes.escola.cat', '2010-01-01');

INSERT INTO matricules (alumne_id, classe_assignatura_id, nota) VALUES
(1, 1, 6.8),
(1, 2, 9.1),
(1, 3, 5.0),
(1, 4, 7.1),
(1, 5, NULL),
(1, 6, 8.2),
(2, 1, NULL),
(2, 2, NULL),
(2, 3, 5.1),
(2, 4, 4.2),
(2, 5, NULL),
(2, 6, 8.8),
(3, 1, 7.9),
(3, 2, 5.1),
(3, 3, NULL),
(3, 4, NULL),
(3, 5, NULL),
(3, 6, NULL),
(4, 1, 4.0),
(4, 2, 7.1),
(4, 3, 6.5),
(4, 4, NULL),
(4, 5, 7.3),
(4, 6, 8.1),
(5, 1, 6.2),
(5, 2, 7.3),
(5, 3, 4.3),
(5, 4, 8.4),
(5, 5, 6.7),
(5, 6, NULL),
(6, 1, 6.2),
(6, 2, NULL),
(6, 3, 6.9),
(6, 4, 5.0),
(6, 5, 3.8),
(6, 6, 9.3),
(7, 1, 7.5),
(7, 2, 6.6),
(7, 3, 9.3),
(7, 4, 6.5),
(7, 5, 9.5),
(7, 6, NULL),
(8, 1, 7.1),
(8, 2, 5.5),
(8, 3, NULL),
(8, 4, 6.6),
(8, 5, NULL),
(8, 6, 5.4),
(9, 7, 3.7),
(9, 8, 7.4),
(9, 9, 6.9),
(9, 10, 9.5),
(9, 11, 6.7),
(9, 12, 8.9),
(10, 7, NULL),
(10, 8, 9.4),
(10, 9, NULL),
(10, 10, 9.5),
(10, 11, 8.0),
(10, 12, NULL),
(11, 7, 6.4),
(11, 8, NULL),
(11, 9, NULL),
(11, 10, NULL),
(11, 11, 3.9),
(11, 12, 6.7),
(12, 7, 8.4),
(12, 8, 6.4),
(12, 9, 3.5),
(12, 10, 9.6),
(12, 11, 8.7),
(12, 12, 7.5),
(13, 7, NULL),
(13, 8, NULL),
(13, 9, 7.6),
(13, 10, 5.5),
(13, 11, 8.5),
(13, 12, NULL),
(14, 7, 8.2),
(14, 8, 4.9),
(14, 9, 9.7),
(14, 10, NULL),
(14, 11, 4.0),
(14, 12, 9.6),
(15, 13, NULL),
(15, 14, NULL),
(15, 15, 6.2),
(15, 16, NULL),
(15, 17, 4.8),
(16, 13, 4.2),
(16, 14, NULL),
(16, 15, 5.8),
(16, 16, 8.5),
(16, 17, 6.8),
(17, 13, 5.5),
(17, 14, 4.3),
(17, 15, NULL),
(17, 16, 8.7),
(17, 17, 6.9),
(18, 13, 5.7),
(18, 14, 7.9),
(18, 15, 6.1),
(18, 16, 9.5),
(18, 17, 7.0),
(19, 13, NULL),
(19, 14, 8.4),
(19, 15, 8.1),
(19, 16, NULL),
(19, 17, 6.9),
(20, 13, NULL),
(20, 14, 9.7),
(20, 15, 9.0),
(20, 16, 6.3),
(20, 17, 4.0),
(21, 13, 5.7),
(21, 14, 6.7),
(21, 15, NULL),
(21, 16, 6.5),
(21, 17, 6.6),
(22, 18, 8.7),
(22, 19, NULL),
(22, 20, NULL),
(22, 21, NULL),
(23, 18, 9.7),
(23, 19, NULL),
(23, 20, 6.2),
(23, 21, NULL),
(24, 18, NULL),
(24, 19, 9.7),
(24, 20, 4.5),
(24, 21, 7.2),
(25, 18, 4.2),
(25, 19, 7.1),
(25, 20, 4.9),
(25, 21, 5.2);

-- exemple: en Pol (15) fa 2n DAW A i repeteix Programació de 1r DAW A
INSERT INTO matricules (alumne_id, classe_assignatura_id, nota) VALUES
(15, 1, 4.5);
