<?php
include('conexao.php');

if (!isset($_GET['id'])) {
    header("Location: adm.php");
    exit;
}

$id = intval($_GET['id']);

$cachorroResult = mysqli_query($conn, "SELECT * FROM cachorros WHERE id = $id");
if (mysqli_num_rows($cachorroResult) == 0) {
    echo "<p>Cachorro não encontrado.</p>";
    echo '<p><a href="adm.php">Voltar</a></p>';
    exit;
}

$cachorro = mysqli_fetch_assoc($cachorroResult);

$usuariosResult = mysqli_query($conn, "SELECT id, nome FROM usuarios ORDER BY nome");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $temperamento = mysqli_real_escape_string($conn, $_POST['temperamento']);
    $pelagem = mysqli_real_escape_string($conn, $_POST['pelagem']);
    $usuario_id = !empty($_POST['usuario_id']) ? intval($_POST['usuario_id']) : "NULL";

    $sql = "UPDATE cachorros 
            SET nome='$nome', temperamento='$temperamento', pelagem='$pelagem', usuario_id=$usuario_id 
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Cachorro atualizado com sucesso!');</script>";
        echo "<script>window.location.href='adm.php';</script>";
        exit;
    } else {
        echo "<p>Erro ao atualizar cachorro: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cachorro</title>
    <link rel="stylesheet" href="styles/estilo_cachorros.css">
</head>
<body>
    <main>
        <h1>Editar Cachorro</h1>
        <form method="POST" action="">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($cachorro['nome']) ?>" required>

            <label for="temperamento">Temperamento:</label>
            <input type="text" name="temperamento" value="<?= htmlspecialchars($cachorro['temperamento']) ?>" required>

            <label for="pelagem">Pelagem:</label>
            <input type="text" name="pelagem" value="<?= htmlspecialchars($cachorro['pelagem']) ?>" required>

            <label for="usuario_id">Usuário (opcional):</label>
            <select name="usuario_id">
                <option value="">Nenhum</option>
                <?php while($user = mysqli_fetch_assoc($usuariosResult)): ?>
                    <option value="<?= $user['id'] ?>" <?= $cachorro['usuario_id'] == $user['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($user['nome']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="submit" value="Atualizar Cachorro">
        </form>

        <a href="adm.php" class="back-link">← Voltar para ADM</a>
    </main>
</body>
</html>
