<?php
require "db.php"; // Conexão com o banco

header("Content-Type: application/json");

$method = $_SERVER["REQUEST_METHOD"];

// Lê o corpo JSON caso venha via fetch
$input = json_decode(file_get_contents("php://input"), true);

// GET: buscar todos os usuários
if ($method === "GET") {
    $sql = "SELECT id, name, email FROM users";
    $result = $conn->query($sql);
    $users = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }

    echo json_encode(["success" => true, "users" => $users]);
    exit;
}

// POST: adicionar ou excluir usuário
if ($method === "POST") {
    // Verifica se é adição de usuário
    if ((isset($_POST["add"]) || ($input && isset($input["add"])))) {
        $name = $input["name"] ?? $_POST["name"] ?? null;
        $email = $input["email"] ?? $_POST["email"] ?? null;

        if ($name && $email) {
            $name = htmlspecialchars(trim($name));
            $email = htmlspecialchars(trim($email));

            $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
            $stmt->bind_param("ss", $name, $email);

            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Usuário adicionado com sucesso."]);
            } else {
                echo json_encode(["success" => false, "message" => "Erro ao adicionar usuário. Verifique se o email já está cadastrado."]);
            }

            $stmt->close();
        } else {
            echo json_encode(["success" => false, "message" => "Dados insuficientes."]);
        }

        exit;
    }

    // Verifica se é exclusão de usuário
    if ((isset($_POST["delete"]) || ($input && isset($input["delete"]))) && (isset($_POST["id"]) || isset($input["id"]))) {
        $id = intval($input["id"] ?? $_POST["id"]);

        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Usuário excluído com sucesso."]);
        } else {
            echo json_encode(["success" => false, "message" => "Erro ao excluir usuário."]);
        }

        $stmt->close();
        exit;
    }

    echo json_encode(["success" => false, "message" => "Ação não reconhecida."]);
    exit;
}

echo json_encode(["success" => false, "message" => "Requisição inválida."]);
exit;
?>
