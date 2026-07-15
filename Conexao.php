<?php
// Configurações de conexão do banco de dados
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "monitor_redes"; // Altere para o nome do banco do monitor

// Cria a conexão utilizando o MySQLi procedural
$conn = mysqli_connect($host, $usuario, $senha, $banco);

// Verifica se a conexão foi bem-sucedida
if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}
?>