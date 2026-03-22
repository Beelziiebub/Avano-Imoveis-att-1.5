<?php
session_start();
header("Content-Type: application/json");

// Conectar ao banco de dados com mysqli
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dashboard_db";

$conn = new mysqli($host, $user, $pass, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Erro ao conectar ao banco de dados."]);
    exit;
}

// Verifica autenticação
if (!isset($_SESSION["user_id"])) {
    echo json_encode(["success" => false, "message" => "Usuário não autenticado.", "autenticado" => false]);
    $conn->close();
    exit;
}

// Exportar CSV
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["export_csv"])) {
    include_once "exportar_csv.php";
    $conn->close();
    exit;
}

// Gerenciamento de usuários
if (isset($_GET["users"])) {
    include_once "usuarios.php";
    $conn->close();
    exit;
}

// Gerenciamento de estatísticas
if (isset($_GET["stats"])) {
    include_once "estatisticas.php";
    $conn->close();
    exit;
}

// Configurações (GET: busca | POST: salva)
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    include_once "configuracoes.php";
    $conn->close();
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["tema"])) {
    include_once "configuracoes.php";
    $conn->close();
    exit;
}

// Se não houver nenhuma requisição válida
echo json_encode(["success" => false, "message" => "Requisição inválida."]);
$conn->close();
?>
