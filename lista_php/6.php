<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Par ou Ímpar</title>
    <style>
    body {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    }

    div {
    width: 300px;
    padding: 20px;
    }
</style>
</head>
<body>
<div>
    <form action="">
        <label for="numero">Número: </label>
        <input type="number" name="numero" id="numero">
        <input type="submit">
    </form>

    <?php

    if (!isset($_GET['numero'])) {
        exit();
    }

    $numero = $_GET['numero'];

    function ePar($n) {
        if ($n % 2 == 0) {
            echo "É par";
        } else {
            echo "É ímpar";
        }
    }

    ePar($numero);

    ?>
</div>
</body>
</html>