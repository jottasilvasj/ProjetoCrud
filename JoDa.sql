CREATE DATABASE IF NOT EXISTS dbteste
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE dbteste;

CREATE TABLE IF NOT EXISTS tbteste (
    codi_t INT AUTO_INCREMENT PRIMARY KEY,
    nome_t VARCHAR(40) NOT NULL,
    email_t VARCHAR(40) NOT NULL,
    senha_t VARCHAR(255) NOT NULL,
    sexo_t CHAR(1) NOT NULL,
    dtna_t DATE NULL
) ENGINE=InnoDB;
