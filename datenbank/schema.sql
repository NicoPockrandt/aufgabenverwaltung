-- Digitale Aufgabenverwaltung: Datenbankschema
-- Überarbeitete Fassung des Entwurfs von 2025, läuft mit MySQL 8 und MariaDB (XAMPP).

CREATE DATABASE IF NOT EXISTS aufgabenverwaltung
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aufgabenverwaltung;

CREATE TABLE IF NOT EXISTS role (
  role_id INT NOT NULL,
  name    VARCHAR(45) NOT NULL,
  PRIMARY KEY (role_id),
  UNIQUE KEY uq_role_name (name)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS user (
  user_id          INT NOT NULL AUTO_INCREMENT,
  username         VARCHAR(45)  NOT NULL,
  first_name       VARCHAR(45)  NOT NULL,
  last_name        VARCHAR(45)  NOT NULL,
  email            VARCHAR(100) NOT NULL,
  password         VARCHAR(255) NOT NULL COMMENT 'nur der Hash aus password_hash()',
  role_id          INT          NOT NULL DEFAULT 2,
  state            TINYINT(1)   NOT NULL DEFAULT 1 COMMENT '1 = aktiv, 0 = gesperrt',
  sign_on_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Registrierung',
  first_sign_in_at DATETIME     NULL COMMENT 'erster Login',
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_user_username (username),
  UNIQUE KEY uq_user_email (email),
  CONSTRAINT fk_user_role FOREIGN KEY (role_id) REFERENCES role (role_id)
) ENGINE = InnoDB;

-- Hochgeladene Aufgaben-PDF
CREATE TABLE IF NOT EXISTS task_file (
  task_file_id INT NOT NULL AUTO_INCREMENT,
  file_name    VARCHAR(255) NOT NULL,
  file_path    VARCHAR(255) NOT NULL,
  uploaded_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (task_file_id)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS task (
  task_id         INT NOT NULL AUTO_INCREMENT,
  name            VARCHAR(100) NOT NULL,
  creator_user_id INT NULL COMMENT 'bleibt leer, wenn der Ersteller gelöscht wurde',
  task_file_id    INT NOT NULL,
  PRIMARY KEY (task_id),
  CONSTRAINT fk_task_creator FOREIGN KEY (creator_user_id) REFERENCES user (user_id)
    ON DELETE SET NULL,
  CONSTRAINT fk_task_file FOREIGN KEY (task_file_id) REFERENCES task_file (task_file_id)
) ENGINE = InnoDB;

-- Bearbeitung einer Aufgabe durch einen Teilnehmer.
-- Bearbeitungszeit = answer_at minus started_at
CREATE TABLE IF NOT EXISTS answer (
  answer_id  INT NOT NULL AUTO_INCREMENT,
  user_id    INT NOT NULL,
  task_id    INT NOT NULL,
  started_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  answer_at  DATETIME NULL,
  comment    TEXT NULL,
  PRIMARY KEY (answer_id),
  UNIQUE KEY uq_answer_user_task (user_id, task_id),
  CONSTRAINT fk_answer_user FOREIGN KEY (user_id) REFERENCES user (user_id) ON DELETE CASCADE,
  CONSTRAINT fk_answer_task FOREIGN KEY (task_id) REFERENCES task (task_id) ON DELETE CASCADE
) ENGINE = InnoDB;

-- Hochgeladene Antwort-PDF. Erneutes Hochladen ersetzt die alte Datei,
-- deshalb gibt es höchstens eine Datei pro Antwort.
CREATE TABLE IF NOT EXISTS answer_file (
  answer_file_id   INT NOT NULL AUTO_INCREMENT,
  answer_id        INT NOT NULL,
  answer_file_name VARCHAR(255) NOT NULL,
  answer_file_path VARCHAR(255) NOT NULL,
  uploaded_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (answer_file_id),
  UNIQUE KEY uq_answer_file_answer (answer_id),
  CONSTRAINT fk_answer_file_answer FOREIGN KEY (answer_id) REFERENCES answer (answer_id)
    ON DELETE CASCADE
) ENGINE = InnoDB;

INSERT IGNORE INTO role (role_id, name) VALUES (1, 'Admin'), (2, 'User');
