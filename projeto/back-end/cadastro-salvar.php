<?php
    //inclui o arquivo de conexão
    include "../conexao/conexao.php";

    //Recebe os dados do formulário
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];

    // Insere os dados na tabela colaboradores
    $sql = "INSERT INTO colaboradores (nome, email, telefone)
            VALUES ('$nome', '$email', '$telefone')";

    //Executa o cadastro
    $conexao->query($sql);

    //Redireciona para a tela de cadastro
    header("Location: ../listar-colaboradores.php");
    exit;
?>
