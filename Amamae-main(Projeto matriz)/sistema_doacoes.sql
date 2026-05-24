CREATE DATABASE sistema_doacoes;
USE sistema_doacoes;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    cpf CHAR(11) DEFAULT NULL,
    cnpj CHAR(14) DEFAULT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('doador', 'mae', 'ong') NOT NULL
);