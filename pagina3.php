<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto CRUD com PHP</title>
</head>
<body>
    <h2>Atualizar aluno <h2>

    <form method="POST" action="atualizar.php">

        <label for="codigo">Código: </label>
        <input type="number"name="codigo" required><br><br>

        <label for="nome">nome: </label>
        <input type="text"name="nome" required><br><br>

        <label for="idade">idade: </label>
        <input type="number"name="idade" required><br><br>

        <label for="email">e-mail: </label>
        <input type="email"name="email" required><br><br>

        <button type="submit">Atualizar</button>
    </form>

</body>
</html>