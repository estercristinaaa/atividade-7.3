<?php
// Para lembrar o que cada um faz
$host = 'localhost';    // Geralmente, 'localhost' para servidores locais
$dbname = 'agenda';     // Nome do banco de dados
$username = 'root';     // Usuário do banco (por padrão, 'root' no MySQL)
$password = '';         // Senha (geralmente vazia no ambiente local)

try {
    // Criação da conexão PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Configura o PDO para lançar exceções em caso de erro
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Caso haja erro de conexão, exibe a mensagem
    die("Falha na conexão: " . $e->getMessage());
}
?>
