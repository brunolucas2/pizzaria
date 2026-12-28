<?php

date_default_timezone_set("America/Recife");

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$root = dirname(__DIR__);

require_once $root . "/vendor/autoload.php";

$env = [];

if (file_exists($root . "/.env")) {
    $env = parse_ini_file($root . "/.env", false, INI_SCANNER_RAW);
}

$secret = getenv("JWT_SECRET") ?: ($env["JWT_SECRET"] ?? null);

if (!$secret) {
    throw new RuntimeException("JWT_SECRET não configurada.");
}

function gerarToken(int $id, string $nome): string
{
    global $secret;

    $payload = [
        "iat" => time(),
        "exp" => time() + 3600,
        "id" => $id,
        "nome" => $nome
    ];

    return JWT::encode($payload, $secret, "HS256");
}

function decodificarToken(string $token): array|false
{
    global $secret;

    try {
        $dados = JWT::decode($token, new Key($secret, "HS256"));

        return (array) $dados;

    } catch (Throwable $e) {
        return false;
    }
}