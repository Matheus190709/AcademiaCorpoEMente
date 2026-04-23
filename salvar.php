<?php
include("conexao.php");

$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$data = $_POST['data_nascimento'];
$telefone = $_POST['telefone'];

$sql = "INSERT INTO alunos (nome, cpf, data_nascimento, telefone)
VALUES ('$nome', '$cpf', '$data', '$telefone')";

if ($conn->query($sql)) {
    echo "Aluno cadastrado com sucesso!<br>";
    echo "<a href='index.php'>Ver alunos</a>";
} else {
    echo "Erro: " . $conn->error;
}
?>