<?php

    $servidor= "localhost";
    $usuario= "root";
    $senha ="";
    $banco = "BDALUNO";

    //MYSQLI

    $conexao = new mysqli($servidor, $usuario, $senha, $banco);

    if ($conexao->connect_error)
    {
        die("Erro de conexão: ".$conexao->connect_error);
        
    }