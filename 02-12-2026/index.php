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

        </div>

        <div class="card">
            <h2>Verificando a aprovação do aluno</h2>

             <?php
                $senha = 1234539823;

                //Verificação do aluno
                if ($senha >= 12345678) {
                    $resultado = "Correta";
                } else {
                    $resultado = "Incorreta";
                }
             ?>

             <p><strong>Senha inserida =</strong> <?= $senha ?></p>
             <p><strong>Status =</strong> <?= $resultado?></p>

        </div>

    </main>


</body>
</html>