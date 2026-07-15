# 🌐 Monitor de Ativos de Rede e Auditoria de Uptime

Este projeto é um sistema de monitoramento backend projetado para verificar a disponibilidade (uptime) de servidores, APIs e ativos de rede em tempo real. Ele foi desenvolvido com o objetivo de unir a lógica de programação backend à segurança e infraestrutura de TI de forma prática e otimizada.

O sistema realiza varreduras automáticas em portas de serviços específicas utilizando sockets TCP, registrando dados de performance e integridade em um banco de dados relacional para futuras auditorias de rede.

---

## 🛠️ Tecnologias Utilizadas

*   **Linguagem:** PHP (Programação Orientada a Objetos - POO)
*   **Banco de Dados:** MySQL
*   **Segurança:** PDO (PHP Data Objects) com Prepared Statements
*   **Redes:** Protocolo TCP e Sockets nativos (`fsockopen`)

---

## 🧠 Arquitetura e Diferenciais Técnicos

### 1. Comunicação de Baixo Nível com Sockets
Em vez de utilizar requisições HTTP comuns que geram overhead na rede, o sistema interage diretamente com a camada de transporte. Através da função `fsockopen()`, ele tenta realizar o *TCP handshake* na porta especificada dentro de um timeout rígido de 3 segundos, garantindo uma avaliação rápida e precisa do status do host.

### 2. Desenvolvimento Seguro (Mitigação de SQL Injection)
A persistência de logs no banco de dados utiliza estritamente **Prepared Statements** via PDO. Isso blinda a aplicação contra ataques de injeção de SQL (SQL Injection), garantindo integridade durante o armazenamento dos dados de auditoria.

### 3. Escalabilidade e Automação
O script `executar_testes.php` foi arquitetado para ser agendado no servidor de hospedagem via **Cron Job (Linux)** ou **Agendador de Tarefas (Windows)**, rodando de forma 100% autônoma em background.

---

## 💾 Modelagem de Dados

A estrutura do banco de dados relacional foi pensada para manter a rastreabilidade e integridade referencial com o uso de chaves estrangeiras (`Foreign Keys`) e deleção em cascata (`ON DELETE CASCADE`).

```sql
CREATE DATABASE monitor_redes;
USE monitor_redes;

CREATE TABLE hosts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    ip_ou_dominio VARCHAR(255) NOT NULL,
    porta INT NOT NULL,
    descricao VARCHAR(255)
);

CREATE TABLE logs_monitoramento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    host_id INT,
    status VARCHAR(10) NOT NULL, -- 'ONLINE' ou 'OFFLINE'
    tempo_resposta_ms INT,
    testado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (host_id) REFERENCES hosts(id) ON DELETE CASCADE
);