<?php 
session_start();
header('Content-Type: application/json');

// Configurações do banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dashboard_db";

// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Falha na conexão: ' . $conn->connect_error]));
}

// Função para buscar usuário pelo e-mail
function getUserByEmail($email) {
    global $conn;
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    return $user ?: null;
}

// Função para registrar novo usuário
function registerUser($email, $password) {
    global $conn;

    if (getUserByEmail($email)) return false;

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $hashedPassword);
    $stmt->execute();
    $stmt->close();

    return true;
}

// Simula o envio de e-mail de redefinição de senha
function sendPasswordResetEmail($email) {
    $resetLink = "https://seusite.com/redefinir-senha?email=" . urlencode($email);
    $subject = "Redefinição de Senha";
    $message = "Clique no link abaixo para redefinir sua senha:\n\n" . $resetLink;

    // OBS: Pode não funcionar em localhost sem SMTP configurado
    return mail($email, $subject, $message);
}

// Verifica se o usuário está autenticado
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['checkAuth'])) {
    echo json_encode(['autenticado' => isset($_SESSION['user_id'])]);
    exit;
}

// Lógica principal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'login':
            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';

            $user = getUserByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $email;
                echo json_encode(['status' => 'success', 'message' => 'Login realizado com sucesso']);
            } else {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Credenciais inválidas']);
            }
            break;

        case 'register':
            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirmPassword'] ?? '';
            $termsAccepted = ($_POST['termsAccepted'] ?? '') === 'true';

            if (!$termsAccepted) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Você deve aceitar os termos de uso!']);
            } elseif ($password !== $confirmPassword) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'As senhas não coincidem!']);
            } elseif (getUserByEmail($email)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Usuário já existe!']);
            } elseif (registerUser($email, $password)) {
                echo json_encode(['status' => 'success', 'message' => 'Cadastro realizado com sucesso!']);
            } else {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Erro ao cadastrar, tente novamente!']);
            }
            break;

        case 'resetPassword':
            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);

            if (getUserByEmail($email)) {
                if (sendPasswordResetEmail($email)) {
                    echo json_encode(['status' => 'success', 'message' => 'Instruções enviadas para o email']);
                } else {
                    http_response_code(500);
                    echo json_encode(['status' => 'error', 'message' => 'Erro ao enviar e-mail de redefinição']);
                }
            } else {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Email não encontrado']);
            }
            break;

        default:
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Ação inválida']);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Método inválido']);
}

$conn->close();
?>
