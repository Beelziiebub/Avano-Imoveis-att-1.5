<?php
require "db.php"; // Conexão com o banco

header("Content-Type: application/json");

// Verifica conexão com o banco
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Erro de conexão com o banco de dados."]);
    exit;
}

$method = $_SERVER["REQUEST_METHOD"];

// === GET: Buscar dados ===
if ($method === "GET") {
    // Usuários ativos
    $sql = "SELECT COUNT(*) as total FROM usuarios WHERE ativo = 1";
    $result = $conn->query($sql);
    $row = $result ? $result->fetch_assoc() : ["total" => 0];
    $usuariosAtivos = $row["total"] ?? 0;

    // Usuários mensais
    $usuariosMensais = [];
    $sql = "SELECT COUNT(*) FROM usuarios WHERE MONTH(data_cadastro) = ? AND YEAR(data_cadastro) = YEAR(CURDATE())";
    $stmt = $conn->prepare($sql);
    for ($i = 1; $i <= 12; $i++) {
        $stmt->bind_param("i", $i);
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $usuariosMensais[] = $total ?: 0;
    }
    $stmt->close();

    echo json_encode([
        "success" => true,
        "usuariosAtivos" => $usuariosAtivos,
        "usuariosMensais" => $usuariosMensais
    ]);
    exit;
}

// === POST: Adicionar estatística ===
if ($method === "POST" && isset($_POST["add"])) {
    if (!empty($_POST["categoria"]) && isset($_POST["valor"])) {
        $categoria = htmlspecialchars(trim($_POST["categoria"]));
        $valor = filter_var($_POST["valor"], FILTER_VALIDATE_FLOAT);
        $data = date("Y-m-d H:i:s");

        if ($valor === false) {
            echo json_encode(["success" => false, "message" => "Valor inválido."]);
            exit;
        }

        $sql = "INSERT INTO estatisticas (categoria, valor, data_registro) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sds", $categoria, $valor, $data);

        $response = $stmt->execute()
            ? ["success" => true, "message" => "Estatística adicionada com sucesso."]
            : ["success" => false, "message" => "Erro ao adicionar estatística."];
        $stmt->close();

        echo json_encode($response);
    } else {
        echo json_encode(["success" => false, "message" => "Dados insuficientes."]);
    }
    exit;
}

// === POST: Atualizar estatística ===
if ($method === "POST" && isset($_POST["update"])) {
    if (isset($_POST["id"], $_POST["categoria"], $_POST["valor"])) {
        $id = intval($_POST["id"]);
        $categoria = htmlspecialchars(trim($_POST["categoria"]));
        $valor = filter_var($_POST["valor"], FILTER_VALIDATE_FLOAT);

        if ($valor === false) {
            echo json_encode(["success" => false, "message" => "Valor inválido."]);
            exit;
        }

        $sql = "UPDATE estatisticas SET categoria=?, valor=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdi", $categoria, $valor, $id);

        $response = $stmt->execute()
            ? ["success" => true, "message" => "Estatística atualizada com sucesso."]
            : ["success" => false, "message" => "Erro ao atualizar estatística."];
        $stmt->close();

        echo json_encode($response);
    } else {
        echo json_encode(["success" => false, "message" => "Dados insuficientes."]);
    }
    exit;
}

// === POST: Excluir estatística ===
if ($method === "POST" && isset($_POST["delete"])) {
    if (isset($_POST["id"])) {
        $id = intval($_POST["id"]);

        $sql = "DELETE FROM estatisticas WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        $response = $stmt->execute()
            ? ["success" => true, "message" => "Estatística excluída com sucesso."]
            : ["success" => false, "message" => "Erro ao excluir estatística."];
        $stmt->close();

        echo json_encode($response);
    } else {
        echo json_encode(["success" => false, "message" => "ID não fornecido."]);
    }
    exit;
}

// Requisição inválida
echo json_encode(["success" => false, "message" => "Requisição inválida."]);
exit;
?>
