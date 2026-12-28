<?php

require_once __DIR__ . "/../config/conn.php";

function buscarGarcomPorNome(string $nome): array|false
{
    global $pdo;

    $sql = "SELECT id, nome, senha
            FROM garcons
            WHERE nome = :nome";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":nome", $nome);
    $stmt->execute();

    return $stmt->fetch();
}

function autenticarGarcom(string $nome, string $senha): array|false
{
    $garcom = buscarGarcomPorNome($nome);

    if (!$garcom) {
        return false;
    }

    if (!password_verify($senha, $garcom["senha"])) {
        return false;
    }

    return [
        "id" => $garcom["id"],
        "nome" => $garcom["nome"]
    ];
}