<?php

require_once __DIR__ . "/../models/GarconsModel.php";
require_once __DIR__ . "/../services/JwtService.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "erro" => "Método não permitido"
    ]);

    exit;
}

$dados = json_decode(file_get_contents("php://input"), true);

$nome = $dados["nome"] ?? "";
$senha = $dados["senha"] ?? "";

if (empty($nome) || empty($senha)) {
    http_response_code(400);

    echo json_encode([
        "erro" => "Informe o nome e a senha"
    ]);

    exit;
}

// Verifica as credenciais do garçom
$garcom = autenticarGarcom($nome, $senha);

if (!$garcom) {
    http_response_code(401);

    echo json_encode([
        "erro" => "Nome ou senha incorretos"
    ]);

    exit;
}

// Gera o JWT
$token = gerarToken(
    (int) $garcom["id"],
    $garcom["nome"]
);

// Retorna os dados do login
echo json_encode([
    "token" => $token,
    "garcom" => $garcom
]);