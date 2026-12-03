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
        <p>Trabalhando com ARRAY e FOR</p>
    </header>
    <main>
        <div class="card">
            <h2>Navegação</h2>
            <a href="sobre.php">Ir para página </a>
        </div>
        
        <div class="card">
            <h2>Exemplo 1: Contagem de número</h2>
            <ul>
            <?php
                //Inicia o contador com o valor 1
                //verifica o contador é menor ou igual a 5
                //Aumenta o contador em 1 a cada repetição
                for ($i=1; $i <= 10; $i++) { 
                    //exibe o numero atual do contador
                    echo "Número: " . $i . "<br>";
                }
            ?>
            </ul>
        </div>

        <div class="card">
            <h2>Exemplo 2: Lista de alunos</h2>

            <?php
                // cria um array com nome de alunos -
                $nome = ["Kauã", "Paulo", "João", "Keven"];
            ?>

            <ul>
                <?php
                    
                    for ($i=0; $i < 4; $i++) { 
                    // exibe o nome de cada aluno na lista
                    echo "<li>" . $nome[$i] . "</li>";
                    }

                ?>
            </ul>
        </div>

        <div class="card">
            <h2>Exibindo frutas</h2>

            <?php
            $frutas = [ "Maçã", "Banana", "Uva", "Laranja", "Morango",
            "Abacaxi", "Melancia", "Mamão", "Manga", "Pera",
            "Kiwi", "Limão", "Melão", "Acerola", "Goiaba", "Ameixa"];
            ?>

            <ul>
                <?php
                for ($i=0; $i < count ($frutas); $i++) { 
                        echo "<li>" . $frutas[$i] . "</li>";
                }
                ?>
            </ul>
            
        </div>

        

    </main>
</body>
</html>