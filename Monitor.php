<?php
// Importa a conexão criada no arquivo anterior
require_once 'Conexao.php';

class Monitor {
    private $link;

    // O construtor agora recebe a conexão mysqli do arquivo principal
    public function __construct($conexao) {
        $this->link = $conexao;
    }

    // Retorna todos os hosts cadastrados usando MySQLi
    public function obterHosts() {
        $sql = "SELECT * FROM hosts";
        $resultado = mysqli_query($this->link, $sql);
        
        if (!$resultado) {
            die("Erro ao buscar hosts: " . mysqli_error($this->link));
        }

        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    }

    // Função que testa se a porta do host está respondendo (camada de rede)
    public function testarConexao($ip_ou_dominio, $porta, $timeout = 3) {
        $inicio = microtime(true);
        
        // Tenta abrir o socket TCP de forma direta
        $conexao = @fsockopen($ip_ou_dominio, $porta, $errno, $errstr, $timeout);
        
        $fim = microtime(true);
        $tempo_resposta = round(($fim - $inicio) * 1000); // Converte para milissegundos

        if (is_resource($conexao)) {
            fclose($conexao);
            return [
                'status' => 'ONLINE',
                'tempo' => $tempo_resposta
            ];
        } else {
            return [
                'status' => 'OFFLINE',
                'tempo' => null
            ];
        }
    }

    // Salva o log usando Prepared Statements seguros no MySQLi
    public function salvarLog($host_id, $status, $tempo_resposta) {
        $sql = "INSERT INTO logs_monitoramento (host_id, status, tempo_resposta_ms) VALUES (?, ?, ?)";
        
        // Prepara a query
        $stmt = mysqli_prepare($this->link, $sql);
        
        if ($stmt) {
            // "isi" significa: i = inteiro (host_id), s = string (status), i = inteiro (tempo)
            mysqli_stmt_bind_param($stmt, "isi", $host_id, $status, $tempo_resposta);
            
            // Executa a query de forma segura
            mysqli_stmt_execute($stmt);
            
            // Fecha a declaração preparada
            mysqli_stmt_close($stmt);
        } else {
            echo "Erro ao preparar gravação de log: " . mysqli_error($this->link);
        }
    }
}
?>