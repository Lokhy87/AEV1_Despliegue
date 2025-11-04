<?php session_start(); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Has perdido</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="app">
    <h1>😢 ¡Has perdido la partida! 😢</h1>
    <p>No pasa nada, ¡puedes intentarlo otra vez!</p>

    <form action="index.php" method="post">
        <button type="submit">Volver a jugar</button>
    </form>
</div>

</body>
</html>