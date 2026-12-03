<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Aprendendo PHP</h1>
        <p>Lista de pesoas</p>
    </header>

    <main>
        <div class="card">
            <h2>Navegação</h2>
            <a href="index.php">Página inicial</a>
        </div>

        <div class="card">
            <h2>Cadastro</h2>
            <?php
                // Cria um array com nome e idade das pessoas
                $pessoas = [
                    ["nome" => "Pedro", "idade" => 16],
                    ["nome" => "Maria", "idade" => 25],
                    ["nome" => "João", "idade" => 15],
                    ["nome" => "Ana", "idade" => 32],
                    ["nome" => "Carlos", "idade" => 17],
                    ["nome" => "José", "idade" => 20],
                    ["nome" => "Keven", "idade" => 18],
                    ["nome" => "Catharina", "idade" => 14]
                ];
            ?>

            <table border="1" width="100%">
                <tr>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th>Situação</th>
                </tr>
                <?php
                    // Percorre todas as pessoas no array
                    for ($i=0; $i < count($pessoas); $i++) {
                        
                    // Menores de idade
                    if ($pessoas[$i]["idade"] < 18) {
                        $situacao = "Menor de idade";
                        $cor = "red";
                    } else {
                        $situacao = "Maior de idade";
                        $cor = "green";
                    }
                    

                ?>
                <tr>
                    <td><?= $pessoas[$i]["nome"] ?></td>
                    <td><?= $pessoas[$i]["idade"] ?></td>
                    <td style="color: <?= $cor ?>"><?= $situacao ?></td>
                </tr>

                

                <?php
                    }
                ?>
                
            </table>
        </div>
    </main>
</body>
</html>