-- Sikai | 5CS045 Week 3 | 01_schema.sql
-- Database: np02cs4a250103 (select it in phpMyAdmin, then open the SQL tab)
-- Creates the six workshop tables, parents first. No existing data is removed.
-- Safe to run again: existing tables are left as they are.

-- Semesters and the BIC level each belongs to
CREATE TABLE IF NOT EXISTS semester (
  semester_id      TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  semester_number  TINYINT UNSIGNED NOT NULL,
  level_no         TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (semester_id),
  CONSTRAINT uq_semester_number UNIQUE (semester_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Modules. RESTRICT: a semester with modules cannot be deleted
CREATE TABLE IF NOT EXISTS module (
  module_id    SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  semester_id  TINYINT UNSIGNED NOT NULL,
  module_code  CHAR(6) NOT NULL,
  title        VARCHAR(100) NOT NULL,
  short_name   VARCHAR(10) NULL,
  description  VARCHAR(255) NOT NULL,
  difficulty   VARCHAR(20) NOT NULL,
  PRIMARY KEY (module_id),
  CONSTRAINT uq_module_code UNIQUE (module_code),
  CONSTRAINT fk_module_semester FOREIGN KEY (semester_id)
    REFERENCES semester (semester_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Weeks. CASCADE: a week has no meaning without its module
CREATE TABLE IF NOT EXISTS week (
  week_id      SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  module_id    SMALLINT UNSIGNED NOT NULL,
  week_number  TINYINT UNSIGNED NOT NULL,
  topic        VARCHAR(100) NOT NULL,
  PRIMARY KEY (week_id),
  CONSTRAINT uq_week_module_number UNIQUE (module_id, week_number),
  CONSTRAINT fk_week_module FOREIGN KEY (module_id)
    REFERENCES module (module_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Lecture, Tutorial, Workshop and so on
CREATE TABLE IF NOT EXISTS resource_type (
  resource_type_id  TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  type_name         VARCHAR(20) NOT NULL,
  PRIMARY KEY (resource_type_id),
  CONSTRAINT uq_resource_type_name UNIQUE (type_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Files. CASCADE with the week; RESTRICT deleting a type that is in use
CREATE TABLE IF NOT EXISTS resource (
  resource_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  week_id           SMALLINT UNSIGNED NOT NULL,
  resource_type_id  TINYINT UNSIGNED NOT NULL,
  file_name         VARCHAR(255) NOT NULL,
  PRIMARY KEY (resource_id),
  CONSTRAINT uq_resource_week_file UNIQUE (week_id, file_name),
  CONSTRAINT fk_resource_week FOREIGN KEY (week_id)
    REFERENCES week (week_id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_resource_resource_type FOREIGN KEY (resource_type_id)
    REFERENCES resource_type (resource_type_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Assessments. CASCADE with the module
CREATE TABLE IF NOT EXISTS assessment (
  assessment_id  SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  module_id      SMALLINT UNSIGNED NOT NULL,
  title          VARCHAR(150) NOT NULL,
  PRIMARY KEY (assessment_id),
  CONSTRAINT fk_assessment_module FOREIGN KEY (module_id)
    REFERENCES module (module_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Check. Expected: the six new tables are in the list, with your tutorial tables
SHOW TABLES;