<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


    session_start();

    if (!isset($_SESSION['players']) || count($_SESSION['players']) < 3) 
    {
        header("Location: players.php");
        exit();
    }

    $perguntas = 
    [
        [
            "pergunta" => "Qual reprodução é feita por um único ser vivo?",
            "resposta" => "Assexuada",
            "dica" => "Cópia"
        ],
        [
            "pergunta" => "Processo das plantas para produzir alimento?",
            "resposta" => "Fotossíntese",
            "dica" => "Luz"
        ],
        [
            "pergunta" => "Qual molécula que contem informação genética?",
            "resposta" => "DNA",
            "dica" => "11010001 (binário)"
        ],
        [
            "pergunta" => "Qual órgão é considerado o segundo coração do corpo humano?",
            "resposta" => "Panturrilha",
            "dica" => "Batata"
        ],
        [
            "pergunta" => "Qual é o maior órgão do corpo humano?",
            "resposta" => "Pele",
            "dica" => "Proteção"
        ],
        [
            "pergunta" => "Qual é o aliemento das plantas?",
            "resposta" => "CO2",
            "dica" => "Refinaria"
        ],
        [
            "pergunta" => "Qual é o nome do conjunto das reações químicas que ocorrem nos seres vivos?",
            "resposta" => "Metabolismo",
            "dica" => "Processo"
        ],
        [
            "pergunta" => "Qual o nome das células que carregam parte do material genético que forma um novo ser?",
            "resposta" => "Gametas",
            "dica" => "União"
        ],
        [
            "pergunta" => "Qual órgão armazena a urina?",
            "resposta" => "Bexiga",
            "dica" => "Reservatório"
        ],
        [
            "pergunta" => "Qual o nome do tipo da célula que contem núcleo?",
            "resposta" => "Eucarionte",
            "dica" => "Complexa"
        ],
        [
            "pergunta" => "Qual o tipo de reprodução que um fragmento cai do corpo de um ser vivo e se torna um novo ser?",
            "resposta" => "Assexuada",
            "dica" => "Bob"
        ],
        [
            "pergunta" => "Qual característica permite aos seres vivos gerar descendentes?",
            "resposta" => "Reprodução",
            "dica" => "Continuidade"
        ],
        [
            "pergunta" => "Qual é a capacidade dos seres vivos de se adaptar ao ambiente ao longo do tempo?",
            "resposta" => "Evolução",
            "dica" => "Mudança"
        ],
        [
            "pergunta" => "Qual é a capacidade de modificar-se para sobreviver melhor?",
            "resposta" => "Adaptação",
            "dica" => "Ajuste"
        ],
        [
            "pergunta" => "Qual é o nome do sistema que protege o corpo contra doenças?",
            "resposta" => "Sistema imunológico",
            "dica" => "Defesa"
        ],
        [
            "pergunta" => "Qual é o nome da estrutura que conecta músculos aos ossos?",
            "resposta" => "Tendão",
            "dica" => "Ligação"
        ],
        [
            "pergunta" => "Qual é o nome do processo de quebra dos alimentos no corpo?",
            "resposta" => "Digestão",
            "dica" => "Transformação"
        ],
        [
            "pergunta" => "Qual é o nome do líquido vermelho do corpo humano?",
            "resposta" => "Sangue",
            "dica" => "Circulação"
        ],
        [
            "pergunta" => "Qual é o nome do sistema responsável pela defesa do corpo?",
            "resposta" => "Sistema imunológico",
            "dica" => "Febre"
        ],
        [
            "pergunta" => "Qual parte da planta segura ela no solo?",
            "resposta" => "Raiz",
            "dica" => "Fixação"
        ],

    ];

    if (!isset($_SESSION['game_started']) || !isset($_SESSION['order']) || !isset($_SESSION['current'])) 
    {
        $_SESSION['game_started'] = true;
        $_SESSION['round'] = $perguntas[array_rand($perguntas)];
        $_SESSION['impostor'] = array_rand($_SESSION['players']);

        $players = $_SESSION['players'];
        shuffle($players);
        $_SESSION['order'] = $players;

        $_SESSION['current'] = 0;
    }

    if (isset($_POST['next'])) 
    {
        $_SESSION['current']++;
    }

    $currentIndex = $_SESSION['current'] ?? 0;
    $order = $_SESSION['order'] ?? [];
    $total = count($order);
    $finished = $currentIndex >= $total;

    if (!$finished) 
    {
        $currentPlayer = $order[$currentIndex];
    }

    function isBiolostor($name)
    {
        return $_SESSION['players'][$_SESSION['impostor']] === $name;
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Jogo</title>
        <link rel="stylesheet" href="../css/index.css">
        <link rel="stylesheet" href="../css/game.css">
    </head>
    <body>

    <h1>Jogo do Impostor</h1>

    <?php if (!$finished): ?>

        <h2>Jogador da vez:</h2>
        <h1><?php echo htmlspecialchars($currentPlayer); ?></h1>

        <form method="POST">
            <button name="reveal">Revelar</button>
        </form>

        <?php
        if (isset($_POST['reveal'])) 
        {

            if (isBiolostor($currentPlayer)) {
                echo "<h2 style='color:red;'>VOCÊ É O BIOLOSTOR</h2>";
                echo "<h3>DICA: " . $_SESSION['round']['dica'] . "</h3>";
            } else {
                echo "<h2 style='color:green;'>VOCÊ É INOCENTE</h2>";
                echo "<h3>PERGUNTA: " . $_SESSION['round']['pergunta'] . "</h3>";
            }

            echo '
            <form method="POST">
                <button name="next">Próximo jogador</button>
            </form>
            ';
        }
        ?>

    <?php else: ?>

        <h2>Todos já viram!</h2>

        <form method="POST">
            <button name="show_impostor">Revelar Impostor</button>
        </form>

        <a href="players.php">Jogar novamente</a>

        <?php
        if (isset($_POST['show_impostor'])) 
        {
            $impostorName = $_SESSION['players'][$_SESSION['impostor']];

            echo "<h1>O BIOLOSTOR era: " . htmlspecialchars($impostorName) . "</h1>";
            echo "<h2>Resposta correta: " . $_SESSION['round']['resposta'] . "</h2>";

            session_destroy();
        }
        ?>

    <?php endif; ?>

    </body>
</html>