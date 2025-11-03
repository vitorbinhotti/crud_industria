create database industria_db;
use industria_db;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
);

CREATE TABLE tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(255) NOT NULL,
    setor VARCHAR(100) NOT NULL,
    prioridade ENUM('Baixa', 'média', 'Alta') NOT NULL,
    status ENUM('A fazer', 'Fazendo', 'Pronto') NOT NULL DEFAULT 'A fazer',
    fk_usuario INT NOT NULL,
    FOREIGN KEY (fk_usuario) REFERENCES usuarios(id)
);
