
<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM tb_cliente WHERE idcliente = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $id);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$cliente = mysqli_fetch_array($resultado);

if (!$cliente) {
    die("Cliente não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
</head>

<body>

    <h2>Editar Cliente</h2>

    <form action="salvar_edicao.php" method="post">

        <input type="hidden" name="idcliente"
               value="<?= $cliente['idcliente'] ?>">

        Nome: <br>
        <input type="text" name="nome"
               value="<?= htmlspecialchars($cliente['nome']) ?>" required>
        <br><br>

        E-mail: <br>
        <input type="email" name="email"
               value="<?= htmlspecialchars($cliente['email']) ?>" required>
        <br><br>

        Telefone: <br>
        <input type="text" name="telefone"
               value="<?= htmlspecialchars($cliente['telefone']) ?>" required>
        <br><br>

        <input type="submit" value="Salvar alterações">

    </form>

    <br>
    <a href="listar_cliente.php">Voltar</a>

</body>
</html>
