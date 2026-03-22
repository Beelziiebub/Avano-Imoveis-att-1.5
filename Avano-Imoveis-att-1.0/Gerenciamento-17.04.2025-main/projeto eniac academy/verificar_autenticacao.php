<?php
// Inicia a sessão (sempre no topo, antes de qualquer saída)
session_start();

// Define o tipo de conteúdo como JSON
header('Content-Type: application/json');

// Estrutura de resposta padrão
$resposta = [
    'autenticado' => false,
    'user_id' => null,
    'nome' => null
];

// Verifica se a sessão contém um ID de usuário
if (isset($_SESSION['user_id'])) {
    $resposta['autenticado'] = true;
    $resposta['user_id'] = $_SESSION['user_id'];
    $resposta['nome'] = $_SESSION['user_nome'] ?? null;
}

// Retorna o JSON com os dados de autenticação
echo json_encode($resposta);
?>
