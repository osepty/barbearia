create database barbearia_db;
use barbearia_db;
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('cliente', 'admin') DEFAULT 'cliente'
);

CREATE TABLE agendamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    servico VARCHAR(50),
    data_agendamento DATE NOT NULL,
    hora_agendamento TIME NOT NULL,
    status ENUM('confirmado', 'cancelado') DEFAULT 'confirmado',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Criando o dono da barbearia (Login: admin@barber.com | Senha: 123)
INSERT INTO usuarios (nome, email, senha, tipo) 
VALUES ('Administrador Mestre', 'admin@barber.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

CREATE TABLE disponibilidade (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hora_inicio TIME NOT NULL,
    hora_fim TIME NOT NULL
);

-- Inserindo um horário padrão para começar
INSERT INTO disponibilidade (hora_inicio, hora_fim) VALUES ('09:00', '18:00');