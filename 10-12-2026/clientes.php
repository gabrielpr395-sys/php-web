<?php
    //inclui o arquivo de conexão
    include "conexao.php";

    //Consulta todos ds funcionários
    $sql = "SELECT * FROM clientes";
    
    // Executa a consulta
    $resultado = $conexao->query($sql)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Tabela Clientes</title>
</head>
<body>
    <header>
        <h1>------------</h1>
        <p>~~~~~~~~~~~~~~</p>
    </header>
        <main>
            <div class="card">
                <table border= "1">
                    <h2>Clientes da empresa</h2>
                    <tr>
                        <th>Id</t>
                        <th>Nome</th>
                        <th>Empresa</th>
                        <th>Código</th>
                    </tr>

                    <?php
                        //Percorre os clientes encontrados
                        while ($clientes = $resultado->fetch_assoc()) {
                    ?>

                    <tr>
                        <td><?= $clientes["id"]; ?></td>
                        <td><?= $clientes["nome"]; ?></td>
                        <td><?= $clientes["empresa"]; ?></td>
                        <td><?= $clientes["codigo"]; ?></td>
                    </tr>
                    <?php
                        }
                    ?>
                </table>
                <br>
                <a href="index.php">Ir para a página Inicial</a>
                <br>
                <a href="departamentos.php">Ir para a página de departamentos</a>
            </div>
        </main>
</body>
</html>