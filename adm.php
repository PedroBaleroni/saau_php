<?php
include('conexao.php');

$sql = "SELECT c.*, u.nome AS dono_nome 
        FROM cachorros c
        LEFT JOIN usuarios u ON c.usuario_id = u.id";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/global.css">
    <link rel="stylesheet" href="styles/estilo_cachorros.css">
    <title>ADM - Gerenciar Cachorros</title>
</head>
<body>
    <main>
        <h1>🐶 Painel do Administrador</h1>

        <a href="index.html" class="btn-criar" style="background-color:#FF3131; margin-right: 8px;">Logout</a>

        <a href="cadastrar_cachorro.php" class="btn-criar">+ Criar Cachorro</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Temperamento</th>
                    <th>Pelagem</th>
                    <th>Dono</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nome']) ?></td>
                            <td><?= htmlspecialchars($row['temperamento']) ?></td>
                            <td><?= htmlspecialchars($row['pelagem']) ?></td>
                            <td><?= $row['dono_nome'] ? htmlspecialchars($row['dono_nome']) : '—' ?></td>
                            <td class="acoes">
                                <a href="editar_cachorro.php?id=<?= $row['id'] ?>" class="btn-editar">✏️ Editar</a>
                                <a href="deletar.php?id=<?= $row['id'] ?>" class="btn-deletar" onclick="return confirm('Tem certeza que deseja excluir este cachorro?')">🗑️ Deletar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color: #777;">Nenhum cachorro cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
