<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Curso PHP</title>
</head>
<body>
    <header>
        <h1>Aprendendo PHP</h1>
        <p>Trabalhando com While</p>
    </header>
    
    <main>
        <div>
            <h2>Contagem com while</h2>
            <?php
                // Inia o contador com o valor 1
                $contador = 1;

                // Repete enquanto o contado for menor ou igual a 5
                while ($contador <= 5) {
                    // exibe o numero atual
                    echo "Número: " . $contador . "<br>";
                    // Aumneta o contador de um em um
                    $contador++;
                }

            ?>
        </div>

        <div class="card">
            <h1>Exercício 1</h1>

            <?php
                $contador = 5;

                while ($contador >= 1) {
                    echo "Número: " . $contador . "<br>";
                    $contador--;
                }
            ?>
        </div>
        
        <div class="card">
            <h1>Exercício 2 - Tabuada</h1>

            <?php
                $contador = 1;
                $numero = 5;

                while ($contador <= 10) {
                    echo "Tabuada: $numero * $contador = " . ($contador * $numero) . "<br>";
                    $contador++;
                }
            ?>
        </div>

        <div class="card">
            <h1>Exercício 2 - Divisão</h1>

            <?php
                $contador = 50;
                $numero = 5;

                while ($contador >= 1) {
                    echo "Divisão: $contador / $numero = " . $contador / $numero . "<br>";
                    $contador-=5;
                    
                }
            ?>
        </div>
        
        <div class="card">
            <h1>Exercicíco 3 - Soma de Números</h1>

            <?php
                $contador = 1;
                $soma = 0;

                while ($contador <= 5) {
                    echo "Soma: $soma + $contador =" . ($soma + $contador) . "<br>";
                
                    $soma = $soma + $contador;

                    $contador++;
                    
                }
            ?>
        </div>

        <div class="card">
            <!--Desafio: Controle de estoque
            Proposta: crie um programa que exiba a quantidade de produtos em estoque,
            começando com 10 unidades e diminuindo 1 unidade a cada venda, até chegar a zero.-->
            <h1>Desafio</h1>
            
            <?php
                $estoque = 10;
                $venda = 0;
                

                while ($estoque >= 0) {
                    echo "Venda = " . $venda .  " - Estoque = " . $estoque . "<br>";

                    $estoque--;
                    $venda++;
                    
                }
            ?>
        </div>

    </main>    
</body>
</html>