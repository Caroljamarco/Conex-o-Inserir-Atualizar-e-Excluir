<?php

    require 'conexao.php';

    $codigo = (int)$_POST["codigo"];
    $nome = $_POST["nome"];
    $idade = (int)$_POST["idade"];
    $email = $_POST["email"];

    $sql ="UPDATE ALUNO SET NOME = ?, IDADE = ?, EMAIL = ? WHERE CODIGO = ?;";

    $stm = $conexao->prepare($sql);

    $stm->bind_param("sisi", $nome, $idade, $email, $codigo);

    if($stm-> execute())
    {
        echo"Aluno atualizado com sucesso!";
    }
    else
    {
        echo "Erro ao atualizar aluno.";
    }

    $stm->close();

    $conexao->close();

    echo "<br>";
    echo '<a href="index.php">Voltar> </a>';
