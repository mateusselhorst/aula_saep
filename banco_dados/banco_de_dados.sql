CREATE DATABASE saepp_db;

USE saepp_db;

CREATE TABLE turmas (
    id_turma INT NOT NULL auto_increment PRIMARY KEY,
    nome VARCHAR(45) NOT NULL,
    serie VARCHAR(45) NOT NULL,
    quantidade_aluno INT NOT NULL DEFAULT (0)
);

CREATE TABLE professores (
    id_professor INT NOT NULL auto_increment PRIMARY KEY,
    nome VARCHAR(45) NOT NULL,
    senha VARCHAR(45) NOT NULL,
    fk_turma INT NOT NULL,
    FOREIGN KEY (fk_turma) REFERENCES turmas(id_turma)
);

CREATE TABLE atividades (
    id_atividade INT NOT NULL auto_increment PRIMARY KEY,
    descricao VARCHAR(45) NOT NULL,
    fk_turma INT NOT NULL,
    FOREIGN KEY (fk_turma) REFERENCES turmas(id_turma),
    fk_professor INT NOT NULL,
    FOREIGN key (fk_professor) REFERENCES professores(id_professor)
);


INSERT INTO professores (nome, senha) VALUES
('Cesar', '1234');