<!--Crie uma função randomize() que imprima no HTML um valor numérico aleatório.-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorteio</title>
   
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

<?php

$min=0;
$max=0;

function randomize($min, $max) {
    return rand($min, $max);
}

if (isset ($_GET["min"]) && isset($_GET["max"]) ){
    $min= $_GET["min"];
    $max= $_GET["max"];
    
    echo "<p>Número sorteado: " . randomize($min, $max) . "</p>";
}

?>

<form>

<label for="min">minimo</label>
<input  name="min" type="number" value="<?php echo $min; ?>">

<label for="max">maximo</label>
<input name="max" type="number" value="<?php echo $max; ?>">

<input type="submit" value="Sortear">

</form>

</body>

</html>