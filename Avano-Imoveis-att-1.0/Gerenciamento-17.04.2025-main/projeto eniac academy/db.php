<?php
// Impede múltiplas inclusões
if (!isset($conn)) {
    // Configurações do banco de dados
    $host = "localhost";
    $dbname = "dashboard_db";
    $user = "root";
    $pass = "";

    try {
        // Criando a conexão com charset e opções seguras
        $conn = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );

        // Comentado para não exibir mensagem em produção
        // echo "Conexão realizada com sucesso.";
    } catch (PDOException $e) {
        // Mensagem genérica por segurança
        die("Erro ao conectar ao banco de dados.");
    }
}
?>
