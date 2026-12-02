<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curso PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Aprendendo PHP</h1>
        <p>Trabalhando com condições IF e ELSE</p>
    </header>
    
    <main>
        <div class="card">
            <h2>Verificando a aprovação do aluno</h2>

             <?php
                $nota = 7.9;

                //Verificação do aluno
                if ($nota >= 8) {
                    $resultado = "Aprovado";
                } else {
                    $resultado = "Reprovado";
                }
             ?>

             <p><strong>Nota do aluno =</strong> <?= $nota ?></p>
             <p><strong>Resultado =</strong> <?= $resultado?></p>

             <br>
             <hr>
             <br>
             <p><strong>Agora vamso trabalhar com IF e ARRAY</strong></p>
             <a href="info.php">Promoções da Black do Griff</a> <br>
             <a href="lou.html">Melhor brawler do Brawl?</a>
        </div>

    </main>


</body>
</html>