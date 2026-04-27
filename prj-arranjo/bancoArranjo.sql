DROP DATABASE IF EXISTS arranjo;
CREATE DATABASE arranjo;
USE arranjo;

-- =====================
-- USUÁRIOS (LOGIN)
-- =====================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('ADM', 'PROFESSOR') NOT NULL,
    matricula VARCHAR(20) UNIQUE
);

-- =====================
-- PROFESSORES
-- =====================
CREATE TABLE professores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20),
    especialidade VARCHAR(100),
    carga_horaria_semanal INT,
    usuario_id INT NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- =====================
-- ALUNOS
-- =====================
CREATE TABLE alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    telefone VARCHAR(20),
    data_nascimento DATE,
    nivel VARCHAR(30),
    quantidade_aulas_disponiveis INT DEFAULT 0,
    quantidade_aulas_ministradas INT DEFAULT 0,
    mensalidade DECIMAL(10,2),
    status BOOLEAN DEFAULT TRUE,
    status_pagamento ENUM('PAGO', 'PENDENTE', 'ATRASADO') DEFAULT 'PENDENTE',
    professor_id INT NOT NULL,
    FOREIGN KEY (professor_id) REFERENCES professores(id)
);

-- =====================
-- AGENDA
-- =====================
CREATE TABLE agenda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    professor_id INT NOT NULL UNIQUE,
    FOREIGN KEY (professor_id) REFERENCES professores(id) ON DELETE CASCADE
);

-- =====================
-- AULAS
-- =====================
CREATE TABLE aulas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    duracao INT NOT NULL,
    observacao TEXT,
    tipo ENUM('PRESENCIAL', 'ONLINE') NOT NULL,
    professor_id INT NOT NULL,
    aluno_id INT NOT NULL,
    FOREIGN KEY (professor_id) REFERENCES professores(id),
    FOREIGN KEY (aluno_id) REFERENCES alunos(id)
);

-- =====================
-- FREQUÊNCIA
-- =====================
CREATE TABLE frequencia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    status ENUM('PRESENTE', 'AUSENTE', 'JUSTIFICADO', 'CANCELADO', 'REMARCADO') NOT NULL,
    data_registro DATE NOT NULL,
    observacoes TEXT,
    aluno_id INT NOT NULL,
    aula_id INT NOT NULL,
    FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE,
    FOREIGN KEY (aula_id) REFERENCES aulas(id) ON DELETE CASCADE,
    UNIQUE (aluno_id, aula_id)
);

-- =====================
-- MATERIAL
-- =====================
CREATE TABLE material (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    tipo ENUM('PDF', 'AUDIO', 'VIDEO', 'IMAGEM', 'OUTRO') NOT NULL,
    descricao TEXT,
    data_cadastro DATE NOT NULL,
    professor_id INT NOT NULL,
    FOREIGN KEY (professor_id) REFERENCES professores(id) ON DELETE CASCADE
);

-- =====================
-- DADOS INICIAIS
-- =====================

-- ADM
INSERT INTO usuarios (email, senha, tipo, matricula)
VALUES (
    'adm@email.com',
    '$2y$10$r0gu09/6294MNXB/AfHUyuKlW43HSCCgvFzAo8wfYvvQkO/f9da7S',
    'ADM',
    'ADM001'
);

-- PROFESSOR (id = 2 automaticamente)
INSERT INTO usuarios (email, senha, tipo, matricula)
VALUES (
    'prof@email.com',
    '$2y$10$r0gu09/6294MNXB/AfHUyuKlW43HSCCgvFzAo8wfYvvQkO/f9da7S',
    'PROFESSOR',
    'PROF001'
);

-- VINCULANDO PROFESSOR AO USUÁRIO
INSERT INTO professores 
(nome, email, telefone, especialidade, carga_horaria_semanal, usuario_id)
VALUES 
('Professor Teste', 'prof@email.com', '48999999999', 'Violão', 20, 2);

-- =====================
-- TESTE
-- =====================
SELECT * FROM usuarios;
SELECT * FROM professores;