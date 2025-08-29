<?php
include('conexao.php');

// Verifica se o id foi enviado
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Garante que seja um número inteiro

    // Executa a deleção
    $sql = "DELETE FROM cachorros WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        // Redireciona de volta para a página do ADM
        header("Location: adm.php"); // substitua pelo nome correto do seu arquivo ADM
        exit;
    } else {
        echo "<p>Erro ao deletar cachorro: " . mysqli_error($conn) . "</p>";
        echo '<p><a href="adm.php">Voltar</a></p>';
    }
} else {
    echo "<p>ID do cachorro não fornecido.</p>";
    echo '<p><a href="adm.php">Voltar</a></p>';
}

$conn->close();
?>
