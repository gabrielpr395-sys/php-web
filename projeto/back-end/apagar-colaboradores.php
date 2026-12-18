<?php
    //nclui o arquivo de conexão
    include "../conexao/conexao.php";

    //Recebe o Id do colaborador
    $id = $_GET["id"];

    //Comando para apagar o colaborador
    $sql = "DELETE FROM colaboradores WHERE id = $id";

    //Executa o comando
    $conexao->query($sql);

    //Redireciona para a lista de colaboradores
    header("Location: ../listar-colaboradores.php");
    exit;


?>