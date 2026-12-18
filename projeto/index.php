
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projetinho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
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
                        <h4> Cadastro de Colaboradores</h4>
                    </div>
                    <div class="card-body">
                        <form action="./back-end/cadastro-salvar.php" method="post">
                            <div class="mb-3">
                                <label for="nome">Nome:</label>
                                <input type="text" name="nome" id="nome" class="form-control" />
                            </div>

                            <div class="mb-3">
                                <label for="email">E-mail:</label>
                                <input type="text" name="email" id="email" class="form-control" />
                            </div>

                            <div class="mb-3">
                                <label for="telefone">Telefone:</label>
                                <input type="text" name="telefone" id="telefone" class="form-control" />
                            </div>
                        

                            <button class="btn-solid theme-success w-100">
                                Cadastrar
                            </button>
                        </form>    

                        
                    </div>
                    

                </div>

            </div>


        </main>


        
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    </body>

</html>