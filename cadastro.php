<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Cadastro de Aluno</h2>

    <form action="salvar.php" method="POST">
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="text" name="cpf" placeholder="CPF" required>
        <input type="date" name="data_nascimento">
        <input type="text" name="telefone" placeholder="Telefone">

        <button type="submit">Cadastrar</button>
    </form>

    <br>
    <a href="index.php">Ver alunos cadastrados</a>
</div>