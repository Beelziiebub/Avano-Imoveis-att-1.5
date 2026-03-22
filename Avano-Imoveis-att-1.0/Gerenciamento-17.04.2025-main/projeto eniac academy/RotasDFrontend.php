<?php
header('Content-Type: application/json');

// Configuração do banco de dados
$host = 'localhost';
$dbname = 'seu_banco';
$user = 'seu_usuario';
$pass = 'sua_senha';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Erro de conexão ao banco.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'login') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Verifica no banco de dados
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario['senha'])) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Login bem-sucedido.',
                'email' => $usuario['email']
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Email ou senha inválidos.'
            ]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Ação inválida.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Método inválido.']);
}
?>
