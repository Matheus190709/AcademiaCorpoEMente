<?php include("conexao.php"); ?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <div class="topo">
        <h2>Lista de Alunos</h2>
        <a href="cadastro.php">+ Novo Aluno</a>
    </div>

    <table>
        <tr>
            <th>Nome</th>
            <th>CPF</th>
            <th>Telefone</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM alunos");

        while($row = $result->fetch_assoc()){
            echo "<tr>
                <td>{$row['nome']}</td>
                <td>{$row['cpf']}</td>
                <td>{$row['telefone']}</td>
            </tr>";
        }
        ?>
    </table>
</div>