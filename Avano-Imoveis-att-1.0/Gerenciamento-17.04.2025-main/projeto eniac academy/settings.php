<?php 
session_start();
require "db.php"; // Conectar ao banco de dados

// Verificar se o usuário está autenticado
if (!isset($_SESSION["user_id"])) {
    echo json_encode(["success" => false, "message" => "Usuário não autenticado."]);
    exit;
}

// Atualizar configurações do usuário (exemplo de atualização de e-mail ou senha)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_settings"])) {
    $user_id = $_SESSION["user_id"];
    $email = $_POST["email"];
    $password = isset($_POST["password"]) ? password_hash($_POST["password"], PASSWORD_DEFAULT) : null;

    // Construção da query para atualizar o e-mail e, caso fornecido, a senha
    $sql = "UPDATE users SET email = :email";

    if ($password) {
        $sql .= ", password = :password";
    }

    $sql .= " WHERE id = :id";

    try {
        // Preparando a query
        $stmt = $conn->prepare($sql);

        // Bind de parâmetros dependendo se a senha foi fornecida
        if ($password) {
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":password", $password);
            $stmt->bindParam(":id", $user_id, PDO::PARAM_INT);
        } else {
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":id", $user_id, PDO::PARAM_INT);
        }

        // Executar a query
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Configurações atualizadas com sucesso."]);
        } else {
            echo json_encode(["success" => false, "message" => "Erro ao atualizar configurações."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erro: " . $e->getMessage()]);
    }

    exit;
}

// Exibir configurações do usuário
$sql = "SELECT email FROM users WHERE id = :id";
try {
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":id", $_SESSION["user_id"], PDO::PARAM_INT);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Retornar as configurações do usuário
    echo json_encode(["success" => true, "user" => $user]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Erro ao consultar configurações: " . $e->getMessage()]);
}
?>
