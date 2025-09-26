<?php
// Inclui o arquivo de conexão com o banco
require_once 'db.php';

// Verifica se o ID foi recebido via GET
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID inválido.');
}

$id = $_GET['id'];

// Busca o funcionário pelo ID
try {
    $stmt = $pdo->prepare("SELECT * FROM funcionarios WHERE id = ?");
    $stmt->execute([$id]);
    $funcionario = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$funcionario) {
        die('Funcionário não encontrado. <a href="index.php">Voltar para a listagem</a>');
    }
} catch (PDOException $e) {
    die("Erro ao buscar funcionário: " . $e->getMessage());
}

// Verifica se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitiza e valida os dados recebidos
    $nome = trim($_POST['nome']);
    $telefone = trim($_POST['telefone']);
    $email = trim($_POST['email']);
    $cargo = trim($_POST['cargo']);
    $turno = $_POST['turno'];

    $errors = [];

    // Validação simples (todos os campos são obrigatórios)
    if (empty($nome)) $errors[] = 'Nome é obrigatório.';
    if (empty($telefone)) $errors[] = 'Telefone é obrigatório.';
    if (empty($email)) $errors[] = 'E-mail é obrigatório.';
    if (empty($cargo)) $errors[] = 'Cargo é obrigatório.';
    if (empty($turno)) $errors[] = 'Turno é obrigatório.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail inválido.';

    // Se não houver erros, salva no banco
    if (empty($errors)) {
        try {
            // Atualiza os dados no banco
            $stmt = $pdo->prepare("UPDATE funcionarios SET nome = ?, telefone = ?, email = ?, cargo = ?, turno = ? WHERE id = ?");
            $stmt->execute([$nome, $telefone, $email, $cargo, $turno, $id]);

            // Redireciona para a página principal após a atualização
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = "Erro ao salvar no banco: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Atualizar Funcionário</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        form {
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        label {
            display: block;
            margin-bottom: 8px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .error {
            color: red;
            font-size: 14px;
        }
        .success {
            color: green;
        }
    </style>
</head>
<body>

    <h1>Atualizar Funcionário</h1>

    <!-- Exibe mensagens de erro, caso existam -->
    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Formulário para atualizar os dados do funcionário -->
    <form action="atualizar.php?id=<?= htmlspecialchars($id) ?>" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" value="<?= isset($nome) ? htmlspecialchars($nome) : htmlspecialchars($funcionario['nome']) ?>" required>

        <label for="telefone">Telefone:</label>
        <input type="text" id="telefone" name="telefone" value="<?= isset($telefone) ? htmlspecialchars($telefone) : htmlspecialchars($funcionario['telefone']) ?>" required>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" value="<?= isset($email) ? htmlspecialchars($email) : htmlspecialchars($funcionario['email']) ?>" required>

        <label for="cargo">Cargo:</label>
        <input type="text" id="cargo" name="cargo" value="<?= isset($cargo) ? htmlspecialchars($cargo) : htmlspecialchars($funcionario['cargo']) ?>" required>

        <label for="turno">Turno:</label>
        <select id="turno" name="turno" required>
            <option value="Manhã" <?= isset($turno) && $turno == 'Manhã' ? 'selected' : ($funcionario['turno'] == 'Manhã' ? 'selected' : '') ?>>Manhã</option>
            <option value="Tarde" <?= isset($turno) && $turno == 'Tarde' ? 'selected' : ($funcionario['turno'] == 'Tarde' ? 'selected' : '') ?>>Tarde</option>
            <option value="Noite" <?= isset($turno) && $turno == 'Noite' ? 'selected' : ($funcionario['turno'] == 'Noite' ? 'selected' : '') ?>>Noite</option>
        </select>

        <!-- Campo oculto para o ID -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($funcionario['id']) ?>">

        <button type="submit">Atualizar</button>
        <a href="index.php"><button type="button">Voltar</button></a>
    </form>

</body>
</html>
