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
SELECT * FROM clientes;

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

-- mudar cargos dos funcionários
UPDATE funcionarios
SET cargo = CASE id
    WHEN 1 THEN 'Jovem Aprendiz'
    WHEN 2 THEN 'Estagiário'
    WHEN 3 THEN 'Auxiliar Administrativo'
    WHEN 4 THEN 'Assistente Administrativo'
    WHEN 5 THEN 'Técnico Especializado'
    WHEN 6 THEN 'Analista Júnior'
    WHEN 7 THEN 'Analista Pleno'
    WHEN 8 THEN 'Analista Sênior'
    WHEN 9 THEN 'Coordenador'
    WHEN 10 THEN 'Gerente de Área'
    ELSE cargo
END
WHERE id IN (1, 2, 3,4, 5, 6, 7, 8, 9, 10);

-- mudar salario dos funcionários
UPDATE funcionarios
SET salario = CASE id
    WHEN 1 THEN '1300.00'
    WHEN 2 THEN '2500.00'
    WHEN 3 THEN '2600.00'
    WHEN 4 THEN '3500.00'
    WHEN 5 THEN '5000.00'
    WHEN 6 THEN '4800.00'
    WHEN 7 THEN '7500.00'
    WHEN 8 THEN '12000.00'
    WHEN 9 THEN '14000.00'
    WHEN 10 THEN '25000.00'
    ELSE salario
END
WHERE id IN (1, 2, 3,4, 5, 6, 7, 8, 9, 10);



DELETE FROM funcionarios
WHERE id = 11;