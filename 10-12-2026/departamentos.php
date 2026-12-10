<?php
    //inclui o arquivo de conexão
    include "conexao.php";

    //Consulta todos ds funcionários
    $sql = "SELECT * FROM departamentos";
    
    // Executa a consulta
    $resultado = $conexao->query($sql)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Tabela departamentos</title>
</head>
<body>
    <header>
        <h1>------------</h1>
        <p>~~~~~~~~~~~~~~</p>
    </header>
        <main>
            <div class="card">
                <table border= "1">
                    <h2>Funcionários da empresa</h2>
                    <tr>
                        <th>Id</t>
                        <th>Nome</th>
                        <th>Responsável</th>
                        <th>Quantidade de funcionários</th>
                    </tr>

                    <?php
                        //Percorre os departamentos encontrados
                        while ($departamentos = $resultado->fetch_assoc()) {
                    ?>

                    <tr>
                        <td><?= $departamentos["id"]; ?></td>
                        <td><?= $departamentos["nome"]; ?></td>
                        <td><?= $departamentos["responsavel"]; ?></td>
                        <td><?= $departamentos["qtd_funcionarios"]; ?></td>
                    </tr>
                    <?php
                        }
                    ?>
                </table>
                <br>
                <a href="index.php">Ir para a página Inicial</a>
                <br>
                <a href="clientes.php">Ir para a página Clientes</a>
            </div>
        </main>
</body>
</html>