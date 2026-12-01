<!--
CREATE DATABASE cadastro;

USE cadastro;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL
);

-->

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
// buscar usuários cadastrados
    $sqlLista = "SELECT * FROM usuarios ORDER BY id DESC";
    $resultado = mysqli_query($conexao, $sqlLista);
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
      flex-direction: column;
      align-items: center;    
      min-height: 100vh;
      margin: 0;
      background-color: aliceblue;
    }

    .container {
      display: flex;         
      width: 100%;          
      flex: 1;                
    }

    .cadastro {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      width: 50%;       
    }

    .lista {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      width: 50%;             
    }

    table {
    border-collapse: collapse;
    }   

    th, td {
    border: 1px solid black;
    padding: 8px;
    }


    </style>

</head>

<body>
    <div class = "container">
<div class = "cadastro">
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

<div class="lista">

        <h1>Usuários cadastrados</h1>

        <table>

            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
            </tr>
            <?php

            if ($resultado && mysqli_num_rows($resultado) > 0) {

                while ($linha = mysqli_fetch_assoc($resultado)) {
            ?>
                <tr>
                    <td><?php echo $linha["id"]; ?></td>
                    <td><?php echo htmlspecialchars($linha["nome"]); ?></td>
                    <td><?php echo htmlspecialchars($linha["email"]); ?></td>
                    <td><?php echo htmlspecialchars($linha["telefone"]); ?></td>
                </tr>
            <?php

                }
            } else {

                echo "<tr><td colspan='4'>Nenhum usuário cadastrado.</td></tr>";

            }

            ?>

        </table>
    </div>

</div>
</div>
</body>

</html>