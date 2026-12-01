<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soma</title>
    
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

    <label for="numeros"></label>
    <input type="text" name="num" id="numeros">
    <button class="somar" type="submit">somar</button>
    
    </form>

    <?php
    somar();
    function somar(){

        if(isset($_GET['num'])){

            $num = explode(" ", $_GET["num"]);
               $soma = 0;
            for($i = 0; $i < count($num); $i++){ 
                $soma = $soma + floatval($num[$i]);
            }

            echo $soma;
        } 

        else{
            echo "erro";
        }
    }

    
    
?>
</div>
</body>
</html>