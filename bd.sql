CREATE DATABASE monitor_redes;
USE monitor_redes;

-- Tabela para cadastrar os servidores que serão testados
CREATE TABLE hosts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    ip_ou_dominio VARCHAR(255) NOT NULL,
    porta INT NOT NULL,
    descricao VARCHAR(255)
);

-- Tabela para registrar o histórico de testes (Auditoria)
CREATE TABLE logs_monitoramento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    host_id INT,
    status VARCHAR(10) NOT NULL, -- 'ONLINE' ou 'OFFLINE'
    tempo_resposta_ms INT,
    testado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (host_id) REFERENCES hosts(id) ON DELETE CASCADE
);

-- alguns dados de teste
INSERT INTO hosts (nome, ip_ou_dominio, porta, descricao) VALUES
('Site Principal (HTTP)', 'google.com', 80, 'Serviço Web padrão'),
('Servidor de Banco de Dados (MySQL)', 'localhost', 3306, 'Monitoramento de banco local'),
('Servidor DNS Google', '8.8.8.8', 53, 'Porta de conexão DNS');