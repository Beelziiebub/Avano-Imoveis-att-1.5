<?php
require "db.php"; // Conexão PDO

header("Content-Type: application/json");

// Função auxiliar para enviar resposta
function responder($success, $message, $extra = []) {
    echo json_encode(array_merge(["success" => $success, "message" => $message], $extra));
    exit;
}

// **Listar usuários**
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $sql = "SELECT id, name, email FROM users";
    $result = $conn->query($sql);
    $users = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        responder(true, "Usuários encontrados.", ["users" => $users]);
    } else {
        responder(false, "Nenhum usuário encontrado.");
    }
}

// **Criar usuário**
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add"])) {
    $name = trim($_POST["name"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';

    if (!$name || !$email || !$password) {
        responder(false, "Nome, e-mail e senha são obrigatórios.");
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Verificar duplicidade de e-mail
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    if (!$check) responder(false, "Erro ao preparar verificação.");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->close();
        responder(false, "E-mail já cadastrado.");
    }
    $check->close();

    // Inserir usuário
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    if (!$stmt) responder(false, "Erro ao preparar inserção.");
    $stmt->bind_param("sss", $name, $email, $passwordHash);

    if ($stmt->execute()) {
        responder(true, "Usuário criado com sucesso.");
    } else {
        responder(false, "Erro ao criar usuário.");
    }
    $stmt->close();
}

// **Atualizar usuário**
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {
    $id = intval($_POST["id"] ?? 0);
    $name = trim($_POST["name"] ?? '');
    $email = trim($_POST["email"] ?? '');

    if (!$id || !$name || !$email) {
        responder(false, "Todos os campos são obrigatórios.");
    }

    $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    if (!$stmt) responder(false, "Erro ao preparar atualização.");
    $stmt->bind_param("ssi", $name, $email, $id);

    if ($stmt->execute()) {
        responder(true, "Usuário atualizado com sucesso.");
    } else {
        responder(false, "Erro ao atualizar usuário.");
    }
    $stmt->close();
}

// **Excluir usuário**
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {
    $id = intval($_POST["id"] ?? 0);

    if (!$id) responder(false, "ID inválido.");

    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    if (!$stmt) responder(false, "Erro ao preparar exclusão.");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        responder(true, "Usuário excluído com sucesso.");
    } else {
        responder(false, "Erro ao excluir usuário.");
    }
    $stmt->close();
}
?>
