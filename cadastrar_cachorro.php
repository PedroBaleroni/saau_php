<?php
include('conexao.php');

$usuariosResult = mysqli_query($conn, "SELECT id, nome FROM usuarios ORDER BY nome");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $temperamento = mysqli_real_escape_string($conn, $_POST['temperamento']);
    $pelagem = mysqli_real_escape_string($conn, $_POST['pelagem']);
    $usuario_id = !empty($_POST['usuario_id']) ? intval($_POST['usuario_id']) : "NULL";

    $sql = "INSERT INTO cachorros (nome, temperamento, pelagem, usuario_id) 
            VALUES ('$nome', '$temperamento', '$pelagem', $usuario_id)";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Cachorro cadastrado com sucesso!');</script>";
        echo "<script>window.location.href='adm.php';</script>";
        exit;
    } else {
        echo "<p>Erro ao cadastrar cachorro: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Cachorro</title>
    <link rel="stylesheet" href="styles/estilo_cachorros.css">
</head>
<body>
    <main>
        <h1>Cadastrar Cachorro</h1>
        <form method="POST" action="">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" placeholder="Nome do cachorro" required>

            <label for="temperamento">Temperamento:</label>
            <input type="text" name="temperamento" placeholder="Ex: Calmo, Brincalhão" required>

            <label for="pelagem">Pelagem:</label>
            <input type="text" name="pelagem" placeholder="Ex: Curta, Longa" required>

            <label for="usuario_id">Usuário (opcional):</label>
            <select name="usuario_id">
                <option value="">Nenhum</option>
                <?php while($user = mysqli_fetch_assoc($usuariosResult)): ?>
                    <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['nome']) ?></option>
                <?php endwhile; ?>
            </select>

            <input type="submit" value="Cadastrar Cachorro">
        </form>

        <a href="adm.php" class="back-link">← Voltar para ADM</a>
    </main>
</body>
</html>
