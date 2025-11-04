<?php session_start(); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>¡Has ganado!</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="app">
    <h1>🎉 ¡Has ganado la partida! 🎉</h1>
    <p>¡Enhorabuena! Adivinaste la palabra.</p>

    <form action="index.php" method="post">
        <button type="submit">Jugar de nuevo</button>
    </form>
</div>

</body>
</html>