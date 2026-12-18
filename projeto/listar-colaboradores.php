<?php
    //inclui o arquivo de conexão
    include "./conexao/conexao.php";

    //Consulta todos ds funcionários
    $sql = "SELECT * FROM colaboradores";
    
    // Executa a consulta
    $resultado = $conexao->query($sql)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
</head>
    <title>Listagem de Colaboradores</title>
</head>
    <body class="bg-light">
        <main class="container">
            <?php
                //inclui o arquivo de navegacão
                include "nav/nav.php";
            ?>

            <div class="col-md-6">
                <div class="card shadow mt-5">
                    <div class="card-header bg-primary text-white ">
                        <h4>Lista de Colaboradores</h4>
                    </div>
                    <div class="card-body">
                <table class="table table-bordered table-striped">
                    <tr>
                        <th>Id</t>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th>Apagar</th>
                    </tr>

                    <?php
                        //Percorre os departamentos encontrados
                        while ($colaboradores = $resultado->fetch_assoc()) {
                    ?>

                    <tr>
                        <td><?= $colaboradores["id"]; ?></td>
                        <td><?= $colaboradores["nome"]; ?></td>
                        <td><?= $colaboradores["email"]; ?></td>
                        <td><?= $colaboradores["telefone"]; ?></td>
                        <td>
                            <a href="./back-end/apagar-colaboradores.php?id=<?=$colaboradores['id'] ?>" 
                            class="btn-solid theme-danger">
                                Apagar
                            </a>
                        </td>
                    </tr>
                    <?php
                        }
                    ?>

                    <a href="index.php" class="btn-solid theme-success w-100">Cadastrar novo colaborador</a>
                </table>
                
            </div>

        </main>


        
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    </body>
</html>