-- ----------------------------------------------------------
-- Script MYSQL pour mcd 
-- ----------------------------------------------------------


-- ----------------------------
-- Table: scrumboard
-- ----------------------------
CREATE TABLE scrumboard (
  id INT NOT NULL,
  nomProjet VARCHAR(255) NOT NULL,
  deadline DATE,
  id_user_create INT NOT NULL,
  date_create DATE NOT NULL,
  id_user_update INT,
  date_update DATE,
  CONSTRAINT scrumboard_PK PRIMARY KEY (id),
  CONSTRAINT id_UNQ UNIQUE (id),
  CONSTRAINT scrumboard_id_user_create_FK FOREIGN KEY (id_user_create) REFERENCES utilisateur (id),
  CONSTRAINT scrumboard_id_user_update_FK FOREIGN KEY (id_user_update) REFERENCES utilisateur (id)
)ENGINE=InnoDB;


-- ----------------------------
-- Table: utilisateur
-- ----------------------------
CREATE TABLE utilisateur (
  id INT NOT NULL,
  nom VARCHAR(255) NOT NULL,
  prenom VARCHAR(255) NOT NULL,
  login VARCHAR(255) NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  CONSTRAINT utilisateur_PK PRIMARY KEY (id),
  CONSTRAINT id_UNQ UNIQUE (id)
)ENGINE=InnoDB;


-- ----------------------------
-- Table: etat
-- ----------------------------
CREATE TABLE etat (
  id INT NOT NULL,
  libelle VARCHAR(255) NOT NULL,
  position INT NOT NULL,
  id_scrumboard INT NOT NULL,
  id_user_create INT NOT NULL,
  date_create DATE NOT NULL,
  id_user_update INT,
  date_update DATE,
  CONSTRAINT etat_PK PRIMARY KEY (id),
  CONSTRAINT id_UNQ UNIQUE (id),
  CONSTRAINT etat_id_scrumboard_FK FOREIGN KEY (id_scrumboard) REFERENCES scrumboard (id),
  CONSTRAINT etat_id_user_create_FK FOREIGN KEY (id_user_create) REFERENCES utilisateur (id),
  CONSTRAINT etat_id_user_update_FK FOREIGN KEY (id_user_update) REFERENCES utilisateur (id)
)ENGINE=InnoDB;


-- ----------------------------
-- Table: tache
-- ----------------------------
CREATE TABLE tache (
  id INT NOT NULL,
  titre VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  estimation DECIMAL(10,2) NOT NULL,
  temps_passe DECIMAL(10,2) NOT NULL,
  position INT NOT NULL,
  id_etat INT NOT NULL,
  id_user_create INT NOT NULL,
  date_create DATE NOT NULL,
  id_user_update INT,
  date_update DATE,
  CONSTRAINT tache_PK PRIMARY KEY (id),
  CONSTRAINT id_UNQ UNIQUE (id),
  CONSTRAINT tache_id_etat_FK FOREIGN KEY (id_etat) REFERENCES etat (id),
  CONSTRAINT tache_id_user_create_FK FOREIGN KEY (id_user_create) REFERENCES utilisateur (id),
  CONSTRAINT tache_id_user_update_FK FOREIGN KEY (id_user_update) REFERENCES utilisateur (id)
)ENGINE=InnoDB;


-- ----------------------------
-- Table: tache_utilisateur
-- ----------------------------
CREATE TABLE tache_utilisateur (
  id_utilisateur INT NOT NULL,
  id_tache INT NOT NULL,
  CONSTRAINT tache_utilisateur_PK PRIMARY KEY (id_utilisateur, id_tache),
  CONSTRAINT tache_utilisateur_id_FK FOREIGN KEY (id_utilisateur) REFERENCES utilisateur (id),
  CONSTRAINT tache_utilisateur_id_tache_FK FOREIGN KEY (id_tache) REFERENCES tache (id)
)ENGINE=InnoDB;


-- ----------------------------
-- Table: checklistItem
-- ----------------------------
CREATE TABLE checklistItem (
  id INT NOT NULL,
  libelle VARCHAR(255) NOT NULL,
  is_traite TINYINT(1) NOT NULL DEFAULT 0,
  id_tache INT NOT NULL,
  id_user_create INT NOT NULL,
  date_create DATE NOT NULL,
  id_user_update INT,
  date_update DATE,
  CONSTRAINT checklistItem_PK PRIMARY KEY (id),
  CONSTRAINT id_UNQ UNIQUE (id),
  CONSTRAINT checklistItem_id_tache_FK FOREIGN KEY (id_tache) REFERENCES tache (id),
  CONSTRAINT checklistItem_id_user_create_FK FOREIGN KEY (id_user_create) REFERENCES utilisateur (id),
  CONSTRAINT checklistItem_id_user_update_FK FOREIGN KEY (id_user_update) REFERENCES utilisateur (id)
)ENGINE=InnoDB;


-- ----------------------------
-- Table: commentaire
-- ----------------------------
CREATE TABLE commentaire (
  id INT NOT NULL,
  commentaire TEXT NOT NULL,
  id_tache INT NOT NULL,
  id_user_create INT NOT NULL,
  date_create DATE NOT NULL,
  id_user_update INT,
  date_update DATE,
  CONSTRAINT commentaire_PK PRIMARY KEY (id),
  CONSTRAINT id_UNQ UNIQUE (id),
  CONSTRAINT commentaire_id_tache_FK FOREIGN KEY (id_tache) REFERENCES tache (id),
  CONSTRAINT commentaire_id_user_create_FK FOREIGN KEY (id_user_create) REFERENCES utilisateur (id),
  CONSTRAINT commentaire_id_user_update_FK FOREIGN KEY (id_user_update) REFERENCES utilisateur (id)
);
/******************************************************************************************************
*                                                                                                     *
*      -->    Désolé, il faut activer cette version pour voir la suite du script !                    *
*                                                                                                     *
*******************************************************************************************************/