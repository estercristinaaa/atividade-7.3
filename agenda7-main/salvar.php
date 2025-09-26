<?php
require "db.php";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$id = (int)($_POST["id"] ?? 0);  // se vier >0, é edição
$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");

// validações simples
if ($nome === "" || $email === "") {
    die("Preencha nome e e-mail.");
}

if ($id > 0) {
    // UPDATE
    $sql = "UPDATE usuarios SET nome = ?, email = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);  // Usando PDO, chamamos o método prepare no objeto $pdo
    if (!$stmt) {
        die("Erro ao preparar: " . $pdo->errorInfo()[2]);
    }

    $stmt->bindParam(1, $nome, PDO::PARAM_STR);
    $stmt->bindParam(2, $email, PDO::PARAM_STR);
    $stmt->bindParam(3, $id, PDO::PARAM_INT);
    $ok = $stmt->execute();

    if ($ok) {
        header("Location: listar.php");  // PRG: evita re-envio do form
        exit;
    } else {
        die("Erro ao atualizar: " . $pdo->errorInfo()[2]);
    }
} else {
    // INSERT
    $sql = "INSERT INTO usuarios (nome, email) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);  // Usando PDO
    if (!$stmt) {
        die("Erro ao preparar: " . $pdo->errorInfo()[2]);
    }

    $stmt->bindParam(1, $nome, PDO::PARAM_STR);
    $stmt->bindParam(2, $email, PDO::PARAM_STR);
    $ok = $stmt->execute();

    if ($ok) {
        header("Location: listar.php");  // após inserir, vai para a lista
        exit;
    } else {
        die("Erro ao inserir: " . $pdo->errorInfo()[2]);
    }
}

?>
