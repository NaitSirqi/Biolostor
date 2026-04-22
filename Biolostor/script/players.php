<?php
    session_start();

    if (!isset($_SESSION['players'])) 
    {
        $_SESSION['players'] = [];
    }

    if (isset($_POST['player-name'])) 
    {
        foreach ($_POST['player-name'] as $player) 
        {
            if (!empty($player)) 
            {
                $_SESSION['players'][] = $player;
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Jogadores</title>
        <link rel="stylesheet" href="../css/index.css">
        <link rel="stylesheet" href="../css/players.css">
    </head>
    <body>
        <h1>Jogadores</h1>
        <a href="../html/home.html">Voltar</a>
        <h2>Adicione os jogadores:</h2>

        <form action="../script/players.php" method="POST">
            <label for="">Nome:</label>
            <input type="text" name="player-name[]" placeholder="Nome do jogador">
            <input type="submit" value="Adicionar Jogador">
        </form>

        <div id="player-list">
            <?php
                foreach ($_SESSION['players'] as $player) 
                {
                    echo "<p>" . htmlspecialchars($player) . "</p>";
                }
            ?>
        </div>

        <?php
            if (count($_SESSION['players']) >= 3) 
            {
                echo '<form action="../script/game.php" method="POST">
                        <button type="submit">Jogar</button>
                    </form>';
            }
        ?>

        <form action="../script/players.php" method="POST">
            <button name="clear">Limpar jogadores</button>

                <?php
                if (isset($_POST['clear'])) 
                {
                    $_SESSION['players'] = [];
                        header("Location: ../script/players.php");
                }
            ?>
        </form>

        <script src="../scripts/players.js"></script>
    </body>
</html>