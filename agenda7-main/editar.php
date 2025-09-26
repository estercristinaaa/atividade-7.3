<?php
// Inclui o arquivo de conexão com o banco
require "db.php"; 

// Verifica se o ID foi passado e se é válido
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { 
    die("ID inválido."); 
}

// Consulta os dados do funcionário usando PDO (alterado 'usuarios' para 'funcionarios')
$sql = "SELECT id, nome, email, telefone, cargo, turno FROM funcionarios WHERE id = ?";
$stmt = $pdo->prepare($sql); // Aqui, usamos o $pdo, já que estamos utilizando PDO
$stmt->execute([$id]);
$funcionario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$funcionario) { 
    die("Funcionário não encontrado.");
}
?>

<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Editar Funcionário</title>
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

        label {
            font-weight: bold;
            color: #555;
        }

        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #45a049;
        }

        a {
            color: #555;
            text-decoration: none;
            padding: 10px 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #f4f4f4;
        }

        a:hover {
            background-color: #ddd;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Editar Funcionário #<?= (int)$funcionario['id'] ?></h2>
        <form method="post" action="salvar.php">
            <!-- Se existir este hidden id, o salvar.php fará UPDATE -->
            <input type="hidden" name="id" value="<?= (int)$funcionario['id'] ?>">

            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" name="nome" value="<?= htmlspecialchars($funcionario['nome']) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($funcionario['email']) ?>" required>
            </div>

            <div class="form-group">
                <label for="telefone">Telefone:</label>
                <input type="text" name="telefone" value="<?= htmlspecialchars($funcionario['telefone']) ?>" required>
            </div>

            <div class="form-group">
                <label for="cargo">Cargo:</label>
                <input type="text" name="cargo" value="<?= htmlspecialchars($funcionario['cargo']) ?>" required>
            </div>

            <div class="form-group">
                <label for="turno">Turno:</label>
                <select name="turno" required>
                    <option value="Manhã" <?= $funcionario['turno'] == 'Manhã' ? 'selected' : '' ?>>Manhã</option>
                    <option value="Tarde" <?= $funcionario['turno'] == 'Tarde' ? 'selected' : '' ?>>Tarde</option>
                    <option value="Noite" <?= $funcionario['turno'] == 'Noite' ? 'selected' : '' ?>>Noite</option>
                </select>
            </div>

            <div class="form-group">
                <button type="submit">Salvar</button>
                <a href="listar.php">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
