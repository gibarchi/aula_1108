<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Formulario de contato</title>
</head>
<body>
    <h1>Fale Conosco</h1>

    <form action="" method="post">
        <label for="nome">Nome: </label><br>
        <input type="text" name="nome" id="nome" required><br><br>

        <label for="email">Email: </label><br>
        <input type="email" name="email" id="email" required><br><br>

        <label for="mensagem">Mensagem: </label><br>
        <textarea type="text" name="mensagem" id="mensagem" rows="5" required></textarea><br><br>

        <input type="submit" value="Enviar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Coleta os dados do formulário 
        $nome = htmlspecialchars($_POST["nome"]);
        $email = htmlspecialchars($_POST["email"]);
        $mensagem = htmlspecialchars($_POST["mensagem"]);

        //Exibe os dados
        echo "<h2>Dados recebidos: </h2>";
        echo "<p><strong>Nome: </strong> $nome </p>";
        echo "<p><strong>Email: </strong> $email </p>";
        echo "<p><strong>Mensagem: </strong> $mensagem</p>";
    }
    ?>
</body>
</html>