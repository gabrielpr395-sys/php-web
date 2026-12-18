<?php
    //Dados de conexão com o banco
    $servidor = "localhost";
    $usuario = "root";
    $senha = "root";
    $banco = "empresa";

    //Realiza a conexão  com o Mysql
    $conexao = new mysqli($servidor, $usuario, $senha, $banco);

    //Verifica se ocorreu algum erro
    if ($conexao->connect_error) {
        die("Erro na conexão: " . $conexao->connect_error);
    }

    //echo "Conexão realizada com sucesso!";
?>