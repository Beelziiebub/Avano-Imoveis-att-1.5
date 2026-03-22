<?php
session_start();
header('Content-Type: application/json');

// Limpa todas as variáveis da sessão
$_SESSION = [];

// Destroi a sessão
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// Resposta JSON
echo json_encode([
    'success' => true,
    'message' => 'Logout realizado com sucesso'
]);
exit;
?>
