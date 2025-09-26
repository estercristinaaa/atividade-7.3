<?php
// Inclui o arquivo de conexão com o banco de dados
require "db.php"; 

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recebe os dados do formulário
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $cargo = trim($_POST['cargo'] ?? '');
    $turno = $_POST['turno'] ?? '';

    // Valida os campos
    if ($nome === "" || $email === "" || $telefone === "" || $cargo === "" || $turno === "") {
        $erro = "Todos os campos são obrigatórios!";
    } else {
        // Verifica se o e-mail já existe no banco
        $sqlCheckEmail = "SELECT COUNT(*) FROM funcionarios WHERE email = ?";
        $stmtCheckEmail = $pdo->prepare($sqlCheckEmail);
        $stmtCheckEmail->execute([$email]);
        $emailExists = $stmtCheckEmail->fetchColumn();

        if ($emailExists) {
            $erro = "Este e-mail já está cadastrado!";
        } else {
            // Prepara a consulta SQL para inserção no banco
            $sql = "INSERT INTO funcionarios (nome, email, telefone, cargo, turno) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            // Executa a consulta e verifica se foi bem-sucedida
            if ($stmt->execute([$nome, $email, $telefone, $cargo, $turno])) {
                $sucesso = "Funcionário cadastrado com sucesso!";
            } else {
                $erro = "Erro ao cadastrar funcionário!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Funcionário</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 50%;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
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

        .actions {
            text-align: center;
        }

        .no-users {
            text-align: center;
            color: #888;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Cadastrar Funcionário</h2>
        
        <?php if (isset($erro)): ?>
            <div class="error"><?= htmlspecialchars($erro) ?></div>
        <?php elseif (isset($sucesso)): ?>
            <div class="success"><?= htmlspecialchars($sucesso) ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" name="nome" value="<?= htmlspecialchars($nome ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="telefone">Telefone:</label>
                <input type="text" name="telefone" value="<?= htmlspecialchars($telefone ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="cargo">Cargo:</label>
                <input type="text" name="cargo" value="<?= htmlspecialchars($cargo ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="turno">Turno:</label>
                <select name="turno" required>
                    <option value="Manhã" <?= isset($turno) && $turno == 'Manhã' ? 'selected' : '' ?>>Manhã</option>
                    <option value="Tarde" <?= isset($turno) && $turno == 'Tarde' ? 'selected' : '' ?>>Tarde</option>
                    <option value="Noite" <?= isset($turno) && $turno == 'Noite' ? 'selected' : '' ?>>Noite</option>
                </select>
            </div>

            <div class="form-group actions">
                <button type="submit">Cadastrar</button>
                <a href="listar.php">Cancelar</a>
            </div>
        </form>
    </div>

</body>
</html>
