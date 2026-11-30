<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];

$sql = "INSERT INTO tb_cliente (nome, email, telefone)
        VALUES (?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sss", $nome, $email, $telefone);

mysqli_stmt_execute($comando);

header("Location: listar_cliente.php");
exit;