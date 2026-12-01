<?php

// conexão com o banco
$servidor = "localhost";
$usuario = "root";
$senha = "1234";
$banco = "cadastro";

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}

$mensagem = "";

//verifica se enviou o form
if (isset($_POST["cadastrar"])) {

    //dados do formulário
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];

    // insert dos dados no banco
    $sql = "INSERT INTO usuarios (nome, email, telefone) VALUES (?, ?, ?)";

    // preparar a consulta
    $stmt = mysqli_prepare($conexao, $sql);

    if ($stmt) {

        //associa os valores
        mysqli_stmt_bind_param($stmt, "sss", $nome, $email, $telefone);

        // executar a consulta
        if (mysqli_stmt_execute($stmt)) {
            $mensagem = "Usuário cadastrado com sucesso!";
        } else {
            $mensagem = "Erro ao cadastrar usuário: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);

    } else {
        $mensagem = "Erro ao preparar consulta: " . mysqli_error($conexao);
    }
}

mysqli_close($conexao);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de usuários</title>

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
    <h1>Cadastro de usuários</h1>

    <form method="POST" action="">

        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" required>

        <br><br>

        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email" required>

        <br><br>

        <label for="telefone">Telefone:</label>
        <input type="text" name="telefone" id="telefone" required>

        <br><br>

        <button type="submit" name="cadastrar">Cadastrar</button>

    </form>

    <p>
        <?php echo htmlspecialchars($mensagem); ?>
    </p>
</div>
</body>

</html>