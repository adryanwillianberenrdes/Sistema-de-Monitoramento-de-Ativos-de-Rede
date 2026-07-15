<?php
require_once 'Conexao.php';
require_once 'Monitor.php';

$monitor = new Monitor($conn);
$hosts = $monitor->obterHosts();

// Detecta se o script está rodando no terminal (CLI) ou navegador
$is_cli = (php_sapi_name() === 'cli');

if ($is_cli) {
    echo "=========================================\n";
    echo " Iniciando varredura de ativos de rede...\n";
    echo "=========================================\n\n";
} else {
    echo "<h1>Iniciando varredura de ativos de rede...</h1><hr>";
}

foreach ($hosts as $host) {
    if ($is_cli) {
        echo "Testando: {$host['nome']} ({$host['ip_ou_dominio']}:{$host['porta']})... ";
    } else {
        echo "Testando: <strong>{$host['nome']}</strong> ({$host['ip_ou_dominio']}:{$host['porta']})... ";
    }
    
    $resultado = $monitor->testarConexao($host['ip_ou_dominio'], $host['porta']);
    $monitor->salvarLog($host['id'], $resultado['status'], $resultado['tempo']);
    
    if ($resultado['status'] === 'ONLINE') {
        if ($is_cli) {
            echo "ONLINE ({$resultado['tempo']}ms)\n";
        } else {
            echo "<span style='color: green; font-weight: bold;'>ONLINE</span> ({$resultado['tempo']}ms)<br>";
        }
    } else {
        if ($is_cli) {
            echo "OFFLINE\n";
        } else {
            echo "<span style='color: red; font-weight: bold;'>OFFLINE</span><br>";
        }
    }
}

mysqli_close($conn);

if ($is_cli) {
    echo "\n=========================================\n";
    echo " Varredura concluída com sucesso!\n";
    echo "=========================================\n";
} else {
    echo "<hr><p>Varredura concluída e conexão encerrada com sucesso.</p>";
}