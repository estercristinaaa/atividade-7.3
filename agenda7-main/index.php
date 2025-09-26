<?php
// Inclui o arquivo de conexão com o banco
require_once 'db.php';

// Verifica se houve requisição para excluir um funcionário
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // Exclui o funcionário do banco de dados
    try {
        $stmt = $pdo->prepare("DELETE FROM funcionarios WHERE id = ?");
        $stmt->execute([$delete_id]);

        // Redireciona para a lista após a exclusão
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        die("Erro ao excluir funcionário: " . $e->getMessage());
    }
}

// Consulta todos os funcionários
try {
    $stmt = $pdo->query("SELECT * FROM funcionarios ORDER BY nome ASC");
    $funcionarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar funcionários: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Funcionários</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h1 {
            margin-bottom: 0;
        }
        .add-btn {
            margin-top: 10px;
            display: inline-block;
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .add-btn:hover {
            background-color: #218838;
        }
        .delete-btn {
            padding: 5px 10px;
            background-color: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 5px;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

    <h1>Funcionários Cadastrados</h1>
    <a class="add-btn" href="cadastrar.php">+ Adicionar Funcionário</a>

    <?php if (count($funcionarios) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>Email</th>
                    <th>Cargo</th>
                    <th>Turno</th>
                    <th>Criado em</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($funcionarios as $func): ?>
                    <tr>
                        <td><?= htmlspecialchars($func['id']) ?></td>
                        <td><?= htmlspecialchars($func['nome']) ?></td>
                        <td><?= htmlspecialchars($func['telefone']) ?></td>
                        <td><?= htmlspecialchars($func['email']) ?></td>
                        <td><?= htmlspecialchars($func['cargo']) ?></td>
                        <td><?= htmlspecialchars($func['turno']) ?></td>
                        <td><?= htmlspecialchars($func['criado_em']) ?></td>
                        <td>
                            <a class="delete-btn" href="index.php?delete_id=<?= $func['id'] ?>" onclick="return confirm('Você tem certeza que deseja excluir este funcionário?')">Excluir</a>
                            <a class="delete-btn" href="editar.php?id=<?= $func['id'] ?>">Editar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Nenhum funcionário cadastrado.</p>
    <?php endif; ?>

</body>
</html>
