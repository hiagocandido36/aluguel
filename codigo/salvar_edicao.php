<?php
require_once "conexao.php";

$id = $_POST['idcliente'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];

$sql = "UPDATE tb_cliente
        SET nome = ?, email = ?, telefone = ?
        WHERE idcliente = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sssi", $nome, $email, $telefone, $id);

mysqli_stmt_execute($comando);

header("Location: listar_cliente.php");
exit;