-- database testes

USE testes;

CREATE TABLE dadostts (
    id_test INT AUTO_INCREMENT PRIMARY KEY,
    dadostps VARCHAR (100),
    execução DATE
);

 SELECT * FROM dadostts;

 ALTER TABLE dadostts ADD COLUMN add1 VARCHAR (100);


-- database empresas

USE empresa;

CREATE TABLE departamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR (100),
    responsavel VARCHAR (100),
    qtd_funcionarios INT
);

SELECT * FROM departamentos;

INSERT INTO departamentos (nome, responsavel, qtd_funcionarios)
VALUES
('Administração', 'Bianca', 12),
('Recursos Humanos (RH)', 'Carlos', 9),
('Tecnologia da Informação (TI)', 'Maria', 8),
('Financas', 'Catharina', 10),
('Marketing', 'Weberton', 10),
('Atendimento ao Cliente (SAC)', 'Sabrina', 10);

SELECT * FROM funcionarios;

UPDATE funcionarios
SET cargo = '';
