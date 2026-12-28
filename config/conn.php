<?php

date_default_timezone_set("America/Recife");

$root = dirname(__DIR__);

$env = parse_ini_file($root . "/.env");

$databaseUrl = $env["DATABASE_URL"] ?? null;

if (!$databaseUrl) {
    die("DATABASE_URL não encontrada no .env");
}

$dados = parse_url($databaseUrl);

$host = $dados["host"];
$port = $dados["port"] ?? 5432;
$dbname = ltrim($dados["path"], "/");
$user = rawurldecode($dados["user"]);
$senha = rawurldecode($dados["pass"]);

$connUrl = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";

try {

    $pdo = new PDO($connUrl, $user, $senha, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    die("Erro ao conectar com o banco de dados.");
}