<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada</title>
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
    <form method="GET">
        <input type="number" name="numero" required>
        <button type="submit">Enviar</button>
    </form>

    <?php
        if(!isset($_GET['numero'])){
            exit();
        }

        $numero = $_GET['numero'];

        function tabuada($n){
        for($i = 1; $i <= 10; $i++){ ?>
        <li><?php echo $n . " * " . $i . " = " . ($i * $n); ?></li><?php
            }
        }

        tabuada($numero);
    ?>
    </div>
</body>

</html>