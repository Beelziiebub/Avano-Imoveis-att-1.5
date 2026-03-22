<?php
require "db.php"; // conexão com o banco
header('Content-Type: application/json');

// Função para retornar JSON e encerrar
function responder($resposta) {
    echo json_encode($resposta);
    exit;
}

// Buscar configuração
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $sql = "SELECT chave, valor FROM configuracoes";
    $result = $conn->query($sql);

    $config = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $config[$row["chave"]] = $row["valor"];
        }
    }

    responder(["success" => true, "configuracoes" => $config]);
}

// Salvar configuração
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);

    if (!isset($data["tema"])) {
        responder(["success" => false, "message" => "Tema não fornecido."]);
    }

    $tema = htmlspecialchars($data["tema"]);
    $sql = "REPLACE INTO configuracoes (chave, valor) VALUES ('tema', ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $tema);

    if ($stmt->execute()) {
        responder(["success" => true, "message" => "Tema salvo com sucesso."]);
    } else {
        responder(["success" => false, "message" => "Erro ao salvar tema."]);
    }
}

$conn->close();
responder(["success" => false, "message" => "Requisição inválida."]);
?>
