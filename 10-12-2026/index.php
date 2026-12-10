<?php
    //inclui o arquivo de conexão
    include "conexao.php";

    //Consulta todos ds funcionários
    $sql = "SELECT * FROM funcionarios";
    
    // Executa a consulta
    $resultado = $conexao->query($sql)
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tabela</title>
    </head>
    <body>
        <header> 
            <h1>Tabela de dados da empresa</h1>
            <p>Aprendendo PHP</p>
        </header>

        <main>
            <div class="card">
                <table border= "1">
                    <h2>Funcionários da empresa</h2>
                    <tr>
                        <th>Id</t>
                        <th>Nome</th>
                        <th>Cargo</th>
                        <th>Salário</th>
                    </tr>

                    <?php
                        //Percorre os funcionários encontrados
                        while ($funcionarios = $resultado->fetch_assoc()) {
                    ?>

                    <tr>
                        <td><?= $funcionarios["id"]; ?></td>
                        <td><?= $funcionarios["nome"]; ?></td>
                        <td><?= $funcionarios["cargo"]; ?></td>
                        <td><?= $funcionarios["salario"]; ?></td>
                    </tr>
                    <?php
                        }
                    ?>
                </table>
                <br>
                <a href="clientes.php">Ir para a página Clientes</a>
                <br>
                <a href="departamentos.php">Ir para a página de departamentos</a>
            </div>
        </main>

    </body>
</html>