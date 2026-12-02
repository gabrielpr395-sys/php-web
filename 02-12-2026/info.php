<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Info</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Black Friday</h1>
        <p>Ofertas de produtos eletrônicos</p>
    </header>

    <main>

        <div class="card">
            <h2>Produtos Disponìveis</h2>
            <?php
                //Cria um Array com o nome dos produtos
                $produtos = ["Notebook", "Smartphone", "Tablet", "Fone de ouvido"];
                //               0            1            2            3
            ?>

            <!-- <?= $produtos[0] ?> -->

            <table border="1" width="100%">
                <tr>
                    <th> ID</th>
                    <th>Produtos</th>
                    <th>Preços</th>
                </tr>
                <tr align="center">
                    <td>1</td>
                    <td><?= $produtos[0]?></td>
                    <td> DE <del>R$3.800,00</del> PARA <strong>R$2.500,00</strong></td>
                </tr>
                <tr align="center">
                    <td>2</td>
                    <td><?= $produtos[1]?></td>
                    <td> DE <del>R$2.600,99</del> PARA <strong>R$1.799,99</strong></td>
                </tr>
                <tr align="center">
                    <td>3</td>
                    <td><?= $produtos[2]?></td>
                    <td> DE <del>R$2.200,00</del> PARA <strong>R$1.399,99</strong></td>
                </tr>
                <tr align="center">
                    <td>4</td>
                    <td><?= $produtos[3]?></td>
                    <td> DE <del>R$350,00</del> PARA <strong>R$145,00</strong></td>
                </tr>
            </table>
            <br>
            <br>
            <a href="index.php">Retornar a página inicial</a>
        </div>   

        <div class="card">
            <h2>Produtos em promoção</h2>

            <?php
                //Array com os nomes dos produtos
                $produtosGerais = ["Notebook", "Smartphone", "Tablet"];

                //Verifica se o notebook está no array
                if (in_array("Notebook", $produtosGerais)) {
                    $mensagem = "Notebook disponível na Black Friday!";
                } else {
                    $mensagem = "Produto não encontrado";
                }
                
            ?>

            <p>Produtos: <?=$mensagem ?></p>
        </div>

    </main>

</body>
</html>